<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\Category;
use App\Models\CheckoutTransaction;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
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
            ->orderedForDisplay()
            ->limit(4)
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
            ->orderedForDisplay()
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
        $lastOrder = $lastOrderNumber
            ? Order::with(['customer', 'items'])->where('order_number', $lastOrderNumber)->first()
            : null;
        $whatsappNumber = SiteSetting::getValue('whatsapp_number', '6285600604388');

        return view('storefront.cart', compact('cart', 'total', 'lastOrder', 'whatsappNumber'));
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

        $productIds = collect($cart)->pluck('product_id')->filter()->unique()->all();
        $productsById = Product::with('images')
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        foreach ($cart as $key => $item) {
            $product = $productsById->get($item['product_id'] ?? null);
            if ($product && $product->images->isNotEmpty()) {
                $cart[$key]['image'] = $product->images->first()->resolved_url;
            }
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
            'university' => 'required|string|max:160',
            'university_other' => 'required_if:university,__other__|nullable|string|max:160',
            'faculty' => 'required|string|max:160',
            'faculty_other' => 'required_if:faculty,__other__|nullable|string|max:160',
            'study_program' => 'required|string|max:120',
            'shipping_option' => 'required|in:pickup_mm_ugm,delivery',
            'address' => 'required_if:shipping_option,delivery|nullable|string',
            'customer_note' => 'nullable|string',
        ], [
            'university_other.required_if' => 'Nama universitas wajib diisi jika memilih Lainnya.',
            'faculty_other.required_if' => 'Nama fakultas wajib diisi jika memilih Lainnya.',
            'address.required_if' => 'Alamat pengiriman wajib diisi jika memilih pengiriman ke rumah / kantor.',
        ]);

        $university = $validated['university'] === '__other__'
            ? trim((string) ($validated['university_other'] ?? ''))
            : $validated['university'];
        $faculty = $validated['faculty'] === '__other__'
            ? trim((string) ($validated['faculty_other'] ?? ''))
            : $validated['faculty'];
        $shippingOption = $validated['shipping_option'];
        $address = $shippingOption === Order::SHIPPING_DELIVERY
            ? trim((string) ($validated['address'] ?? ''))
            : 'Diambil sendiri di MM UGM';

        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);

        $order = DB::transaction(function () use ($validated, $cart, $total, $university, $faculty, $shippingOption, $address) {
            $customer = Customer::create([
                'full_name' => $validated['full_name'],
                'whatsapp' => $validated['whatsapp'],
                'university' => $university,
                'faculty' => $faculty,
                'study_program' => trim((string) $validated['study_program']),
                'address' => $address,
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
                'shipping_option' => $shippingOption,
                'customer_id' => $customer->id,
                'total' => $total,
                'shipping_cost' => 0,
                'admin_fee' => 0,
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

        $order->load(['customer', 'items']);

        session()->forget('cart');
        session(['last_order_number' => $order->order_number]);

        $whatsappNumber = SiteSetting::getValue('whatsapp_number', '6285600604388');

        return redirect()
            ->away($order->whatsappUrl($whatsappNumber))
            ->withCookie(cookie('last_order_number', $order->order_number, 60 * 24 * 30));
    }

    public function customOrder()
    {
        $whatsappNumber = SiteSetting::getValue('whatsapp_number', '6285600604388');

        return view('storefront.custom-order', compact('whatsappNumber'));
    }

    public function qris(BankAccount $bankAccount)
    {
        if (! $bankAccount->isQris() || ! $bankAccount->qris_image_path) {
            abort(404);
        }

        if (! $bankAccount->is_active && ! auth()->check()) {
            abort(404);
        }

        return view('storefront.qris', [
            'qris' => $bankAccount,
        ]);
    }
}
