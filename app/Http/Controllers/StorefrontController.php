<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\Category;
use App\Models\CheckoutTransaction;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StorefrontController extends Controller
{
    public function home()
    {
        $featured = Product::with(['category', 'images'])
            ->where('is_featured', true)
            ->orderBy('id')
            ->limit(3)
            ->get();

        $whatsappNumber = SiteSetting::getValue('whatsapp_number', '6285600604388');

        return view('storefront.home', compact('featured', 'whatsappNumber'));
    }

    public function shop(Request $request)
    {
        $categories = Category::all();
        $activeCategory = $request->query('category');

        $products = Product::with(['category', 'images'])
            ->when($activeCategory, function ($query, $slug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
            })
            ->orderBy('id')
            ->get();

        return view('storefront.shop', compact('products', 'categories', 'activeCategory'));
    }

    public function product(string $slug)
    {
        $product = Product::with(['category', 'images', 'sizes', 'variants', 'motifs', 'sizeCharts'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('storefront.product', compact('product'));
    }

    public function cart(Request $request)
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
        $lastOrderNumber = session('last_order_number') ?: $request->cookie('last_order_number');
        $lastOrder = $lastOrderNumber ? Order::where('order_number', $lastOrderNumber)->first() : null;

        return view('storefront.cart', compact('cart', 'total', 'lastOrder'));
    }

    public function addToCart(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'size_code' => 'required|string|max:30',
            'size_name' => 'required|string|max:80',
            'variant' => 'nullable|string|max:100',
            'motif' => 'nullable|string|max:100',
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $product = Product::with(['category', 'images'])->findOrFail($data['product_id']);
        $cart = session('cart', []);

        $key = md5($product->id . '|' . $data['size_code'] . '|' . ($data['variant'] ?? '') . '|' . ($data['motif'] ?? ''));

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += (int) $data['quantity'];
        } else {
            $cart[$key] = [
                'key' => $key,
                'product_id' => $product->id,
                'slug' => $product->slug,
                'name' => $product->name,
                'category_name' => $product->category?->name ?? 'Merchandise',
                'category_slug' => $product->category?->slug ?? 'custom',
                'price' => (float) $product->price,
                'image' => $product->images->first()?->resolved_url ?? '',
                'size_code' => $data['size_code'],
                'size_name' => $data['size_name'],
                'variant' => $data['variant'] ?? null,
                'motif' => $data['motif'] ?? null,
                'quantity' => (int) $data['quantity'],
            ];
        }

        session(['cart' => $cart]);

        return redirect()->route('cart');
    }

    public function updateCart(Request $request)
    {
        $quantities = $request->input('quantities', []);
        $cart = session('cart', []);

        foreach ($quantities as $key => $qty) {
            if (isset($cart[$key])) {
                $qty = (int) $qty;
                if ($qty <= 0) {
                    unset($cart[$key]);
                } else {
                    $cart[$key]['quantity'] = $qty;
                }
            }
        }

        session(['cart' => $cart]);

        if ($request->expectsJson()) {
            $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
            $count = collect($cart)->sum('quantity');

            return response()->json([
                'total' => $total,
                'total_formatted' => 'Rp ' . number_format($total, 0, ',', '.'),
                'count' => $count,
                'empty' => empty($cart),
            ]);
        }

        return redirect()->route('cart');
    }

    public function removeCartItem(string $key)
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);

        return redirect()->route('cart');
    }

    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->with('success', 'Keranjang masih kosong.');
        }

        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);

        return view('storefront.checkout', compact('cart', 'total'));
    }

    public function processCheckout(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart');
        }

        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'whatsapp' => 'required|string|max:30',
            'address' => 'required|string',
            'customer_note' => 'nullable|string',
        ]);

        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);

        $order = DB::transaction(function () use ($validated, $cart, $total) {
            $customer = Customer::create([
                'full_name' => $validated['full_name'],
                'whatsapp' => $validated['whatsapp'],
                'address' => $validated['address'],
            ]);

            $trx = CheckoutTransaction::create([
                'transaction_code' => 'TRX-' . strtoupper(Str::random(8)),
                'customer_id' => $customer->id,
                'total' => $total,
            ]);

            $firstItem = reset($cart);
            $categoryKey = $firstItem['category_slug'] ?? 'custom';

            $order = Order::create([
                'checkout_transaction_id' => $trx->id,
                'order_number' => 'TW-' . now()->format('ymd') . '-' . strtoupper(Str::random(5)),
                'category_key' => $categoryKey,
                'customer_id' => $customer->id,
                'total' => $total,
                'payment_status' => 'waiting_payment',
                'production_status' => 'created',
                'customer_note' => $validated['customer_note'] ?? null,
                'payment_expired_at' => now()->addHours(24),
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'category_name' => $item['category_name'],
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'selected_size_code' => $item['size_code'],
                    'selected_size_name' => $item['size_name'],
                    'selected_variant' => $item['variant'],
                    'selected_motif' => $item['motif'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');
        session(['last_order_number' => $order->order_number]);

        return redirect()
            ->route('payment.proof', ['orderNumber' => $order->order_number])
            ->withCookie(cookie('last_order_number', $order->order_number, 60 * 24 * 30));
    }

    public function paymentProof(string $orderNumber)
    {
        $order = Order::with(['customer', 'items', 'payments'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $banks = BankAccount::where('is_active', true)->get();
        $whatsappNumber = SiteSetting::getValue('whatsapp_number', '6285600604388');

        return view('storefront.payment-proof', compact('order', 'banks', 'whatsappNumber'));
    }

    public function submitPaymentProof(Request $request, string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        $validated = $request->validate([
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'amount' => 'required|numeric|min:1',
            'proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $path = $request->file('proof')->store('payment-proofs', 'public');

        Payment::create([
            'order_id' => $order->id,
            'bank_account_id' => $validated['bank_account_id'] ?? null,
            'amount' => $validated['amount'],
            'proof_path' => $path,
            'status' => 'waiting_verification',
            'submitted_at' => now(),
        ]);

        $order->update([
            'payment_status' => 'waiting_verification',
        ]);

        session(['last_order_number' => $order->order_number]);

        return redirect()
            ->route('payment.proof', ['orderNumber' => $order->order_number])
            ->withCookie(cookie('last_order_number', $order->order_number, 60 * 24 * 30));
    }

    public function customOrder()
    {
        $whatsappNumber = SiteSetting::getValue('whatsapp_number', '6285600604388');

        return view('storefront.custom-order', compact('whatsappNumber'));
    }
}
