<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $payments = Payment::query()
            ->with(['order.customer', 'bankAccount'])
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('order', function ($oq) use ($search) {
                    $oq->where('order_number', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($cq) => $cq->where('full_name', 'like', "%{$search}%"));
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest('submitted_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.payments.index', compact('payments', 'search', 'status'));
    }

    public function approve(Payment $payment): RedirectResponse
    {
        DB::transaction(function () use ($payment): void {
            $payment->update([
                'status' => 'approved',
                'verified_at' => now(),
            ]);

            if ($payment->order) {
                $payment->order->update([
                    'payment_status' => 'approved',
                    'production_status' => $payment->order->production_status === 'completed' ? 'completed' : 'processing',
                    'admin_confirmed_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'Pembayaran berhasil disetujui dan pesanan diproses.');
    }

    public function reject(Payment $payment): RedirectResponse
    {
        DB::transaction(function () use ($payment): void {
            $payment->update([
                'status' => 'rejected',
                'verified_at' => now(),
            ]);

            $payment->order?->update([
                'payment_status' => 'rejected',
            ]);
        });

        return back()->with('success', 'Pembayaran ditolak. Pembeli dapat mengunggah ulang bukti transfer.');
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:waiting_verification,approved,rejected'],
        ]);

        DB::transaction(function () use ($payment, $validated): void {
            $payment->update([
                'status' => $validated['status'],
                'verified_at' => $validated['status'] === 'waiting_verification' ? null : now(),
            ]);

            if ($payment->order) {
                $orderUpdates = ['payment_status' => $validated['status']];
                if ($validated['status'] === 'approved') {
                    $orderUpdates['production_status'] = $payment->order->production_status === 'completed' ? 'completed' : 'processing';
                    $orderUpdates['admin_confirmed_at'] = now();
                }
                $payment->order->update($orderUpdates);
            }
        });

        return back()->with('success', 'Status verifikasi pembayaran berhasil diperbarui.');
    }
}
