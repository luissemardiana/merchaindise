<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $paymentStatus = (string) $request->query('payment_status', '');
        $productionStatus = (string) $request->query('production_status', '');

        $orders = Order::query()
            ->with(['customer', 'items'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($cq) use ($search) {
                            $cq->where('full_name', 'like', "%{$search}%")
                                ->orWhere('whatsapp', 'like', "%{$search}%");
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

    public function show(Order $order): View
    {
        $order->load(['customer', 'items', 'payments.bankAccount']);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'in:waiting_payment,waiting_verification,approved,rejected'],
            'production_status' => ['required', 'in:created,processing,completed'],
            'customer_note' => ['nullable', 'string'],
        ]);

        if ($validated['payment_status'] === 'approved' && ! $order->admin_confirmed_at) {
            $validated['admin_confirmed_at'] = now();
        }

        DB::transaction(function () use ($order, $validated): void {
            $order->update($validated);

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
