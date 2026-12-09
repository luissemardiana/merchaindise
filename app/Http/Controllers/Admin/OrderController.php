<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\CheckoutTransaction;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $paymentStatus = (string) $request->query('payment_status', '');
        $productionStatus = (string) $request->query('production_status', '');

        $orders = Order::query()
            ->with(['customer', 'items.product.images'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($cq) use ($search) {
                            $cq->where('full_name', 'like', "%{$search}%")
                                ->orWhere('whatsapp', 'like', "%{$search}%")
                                ->orWhere('university', 'like', "%{$search}%")
                                ->orWhere('faculty', 'like', "%{$search}%")
                                ->orWhere('study_program', 'like', "%{$search}%");
                        });
                });
            })
            ->when($paymentStatus !== '', fn ($query) => $query->where('payment_status', $paymentStatus))
            ->when($productionStatus !== '', fn ($query) => $query->where('production_status', $productionStatus))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'search', 'paymentStatus', 'productionStatus'));
    }

    public function create(): View
    {
        $products = Product::with(['category', 'variants', 'motifs'])
            ->orderBy('name')
            ->get();

        $sizes = Size::whereNotIn('code', ['P_LENGTH', 'L_WIDTH'])
            ->orderBy('sort_order')
            ->get();

        return view('admin.orders.create', compact('products', 'sizes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'university' => ['required', 'string', 'max:160'],
            'university_other' => ['required_if:university,__other__', 'nullable', 'string', 'max:160'],
            'faculty' => ['required', 'string', 'max:160'],
            'faculty_other' => ['required_if:faculty,__other__', 'nullable', 'string', 'max:160'],
            'study_program' => ['required', 'string', 'max:120'],
            'shipping_option' => ['required', 'in:pickup_mm_ugm,delivery'],
            'address' => ['required_if:shipping_option,delivery', 'nullable', 'string'],
            'shipping_cost' => ['nullable', 'numeric', 'min:0'],
            'admin_fee' => ['nullable', 'numeric', 'min:0'],
            'payment_status' => ['required', 'in:waiting_payment,waiting_verification,approved,rejected'],
            'production_status' => ['required', 'in:created,processing,completed'],
            'customer_note' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.size_code' => ['required', 'string', 'max:30'],
            'items.*.variant' => ['nullable', 'string', 'max:100'],
            'items.*.motif' => ['nullable', 'string', 'max:100'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:500'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
        ], [
            'items.required' => 'Tambahkan minimal 1 item produk.',
            'items.min' => 'Tambahkan minimal 1 item produk.',
            'university_other.required_if' => 'Nama universitas wajib diisi jika memilih Lainnya.',
            'faculty_other.required_if' => 'Nama fakultas wajib diisi jika memilih Lainnya.',
            'address.required_if' => 'Alamat pengiriman wajib diisi untuk opsi pengiriman ke alamat.',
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

        $shippingCost = max(0.0, (float) ($validated['shipping_cost'] ?? 0));
        $adminFee = max(0.0, (float) ($validated['admin_fee'] ?? 0));

        $productIds = collect($validated['items'])->pluck('product_id')->unique()->all();
        $productsById = Product::with('category')->whereIn('id', $productIds)->get()->keyBy('id');
        $sizesByCode = Size::all()->keyBy('code');

        $preparedItems = [];
        $itemsSubtotal = 0.0;
        $firstCategoryKey = 'custom';

        foreach ($validated['items'] as $idx => $itemInput) {
            $product = $productsById->get((int) $itemInput['product_id']);
            if (! $product) {
                continue;
            }
            if ($idx === 0) {
                $firstCategoryKey = strtolower((string) ($product->category?->slug ?: 'custom'));
            }

            $sizeCode = trim((string) $itemInput['size_code']);
            $sizeName = $sizesByCode->get($sizeCode)?->display_name ?? ($sizeCode === 'ALL' ? 'All Size' : $sizeCode);
            $unitPrice = ($itemInput['unit_price'] !== null && $itemInput['unit_price'] !== '')
                ? (float) $itemInput['unit_price']
                : (float) $product->price;
            $qty = (int) $itemInput['quantity'];
            $itemsSubtotal += $unitPrice * $qty;

            $preparedItems[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'category_name' => $product->category?->name ?? 'Merchandise',
                'unit_price' => $unitPrice,
                'quantity' => $qty,
                'selected_size_code' => $sizeCode,
                'selected_size_name' => $sizeName,
                'selected_variant' => trim((string) ($itemInput['variant'] ?? '')) ?: null,
                'selected_motif' => trim((string) ($itemInput['motif'] ?? '')) ?: null,
            ];
        }

        $grandTotal = $itemsSubtotal + $shippingCost + $adminFee;

        $order = DB::transaction(function () use (
            $validated,
            $university,
            $faculty,
            $shippingOption,
            $address,
            $shippingCost,
            $adminFee,
            $grandTotal,
            $firstCategoryKey,
            $preparedItems
        ): Order {
            $customer = Customer::create([
                'full_name' => trim((string) $validated['full_name']),
                'whatsapp' => trim((string) $validated['whatsapp']),
                'university' => $university,
                'faculty' => $faculty,
                'study_program' => trim((string) $validated['study_program']),
                'address' => $address,
            ]);

            $trx = CheckoutTransaction::create([
                'transaction_code' => 'TRX-' . strtoupper(Str::random(8)),
                'customer_id' => $customer->id,
                'total' => $grandTotal,
            ]);

            $order = Order::create([
                'checkout_transaction_id' => $trx->id,
                'order_number' => 'TW-' . now()->format('ymd') . '-' . strtoupper(Str::random(5)),
                'category_key' => Str::limit($firstCategoryKey, 20, ''),
                'shipping_option' => $shippingOption,
                'customer_id' => $customer->id,
                'total' => $grandTotal,
                'shipping_cost' => $shippingCost,
                'admin_fee' => $adminFee,
                'payment_status' => $validated['payment_status'],
                'production_status' => $validated['production_status'],
                'customer_note' => trim((string) ($validated['customer_note'] ?? '')) ?: null,
                'admin_confirmed_at' => $validated['payment_status'] === 'approved' ? now() : null,
                'payment_expired_at' => now()->addHours(24),
            ]);

            foreach ($preparedItems as $itemData) {
                OrderItem::create([
                    'order_id' => $order->id,
                    ...$itemData,
                ]);
            }

            return $order;
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', "Pesanan manual {$order->order_number} berhasil dicatat.");
    }

    public function show(Order $order): View
    {
        $order->load(['customer', 'items.product.images', 'payments.bankAccount']);
        $banks = BankAccount::where('is_active', true)->orderedForDisplay()->get();

        return view('admin.orders.show', compact('order', 'banks'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'in:waiting_payment,waiting_verification,approved,rejected'],
            'production_status' => ['required', 'in:created,processing,completed'],
            'shipping_option' => ['nullable', 'in:pickup_mm_ugm,delivery'],
            'shipping_cost' => ['nullable', 'numeric', 'min:0'],
            'admin_fee' => ['nullable', 'numeric', 'min:0'],
            'shipping_address' => ['nullable', 'string'],
            'customer_note' => ['nullable', 'string'],
        ]);

        $order->load(['items', 'customer', 'checkoutTransaction']);

        $updateData = [
            'payment_status' => $validated['payment_status'],
            'production_status' => $validated['production_status'],
            'customer_note' => $validated['customer_note'] ?? $order->customer_note,
        ];

        if (! empty($validated['shipping_option'])) {
            $updateData['shipping_option'] = $validated['shipping_option'];
        }

        if ($request->has('shipping_cost') || $request->has('admin_fee')) {
            $shippingCost = max(0.0, (float) ($validated['shipping_cost'] ?? $order->shipping_cost ?? 0));
            $adminFee = max(0.0, (float) ($validated['admin_fee'] ?? $order->admin_fee ?? 0));
            $itemsSubtotal = $order->itemsSubtotal();

            $updateData['shipping_cost'] = $shippingCost;
            $updateData['admin_fee'] = $adminFee;
            $updateData['total'] = $itemsSubtotal + $shippingCost + $adminFee;
        }

        if ($validated['payment_status'] === 'approved' && ! $order->admin_confirmed_at) {
            $updateData['admin_confirmed_at'] = now();
        }

        DB::transaction(function () use ($request, $order, $validated, $updateData): void {
            $order->update($updateData);

            if (isset($updateData['total']) && $order->checkoutTransaction) {
                $order->checkoutTransaction->update(['total' => $updateData['total']]);
            }

            if ($request->has('shipping_address') && $order->customer) {
                $addr = trim((string) ($validated['shipping_address'] ?? ''));
                $finalOption = $updateData['shipping_option'] ?? $order->shipping_option;
                $order->customer->update([
                    'address' => $addr !== ''
                        ? $addr
                        : ($finalOption === Order::SHIPPING_PICKUP_MM_UGM ? 'Diambil sendiri di MM UGM' : $order->customer->address),
                ]);
            }

            if (in_array($validated['payment_status'], ['approved', 'rejected'], true)) {
                $order->payments()
                    ->where('status', 'waiting_verification')
                    ->update([
                        'status' => $validated['payment_status'],
                        'verified_at' => now(),
                    ]);
            }
        });

        return back()->with('success', "Pesanan {$order->order_number} berhasil diperbarui.");
    }

    public function destroy(Order $order): RedirectResponse
    {
        $number = $order->order_number;
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', "Pesanan {$number} berhasil dihapus.");
    }
}
