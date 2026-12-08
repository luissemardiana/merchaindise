<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $bankAccountId = (string) $request->query('bank_account_id', '');
        $month = trim((string) $request->query('month', ''));
        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = '';
        }

        $baseQuery = Payment::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('order', function ($oq) use ($search) {
                    $oq->where('order_number', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($cq) => $cq->where('full_name', 'like', "%{$search}%"));
                });
            })
            ->when($bankAccountId !== '', fn ($query) => $query->where('bank_account_id', $bankAccountId))
            ->when($month !== '', function ($query) use ($month) {
                [$year, $monthNum] = explode('-', $month);
                $query->whereYear('submitted_at', (int) $year)
                    ->whereMonth('submitted_at', (int) $monthNum);
            });

        $summary = [
            'approved_total' => (float) (clone $baseQuery)->where('status', 'approved')->sum('amount'),
            'approved_count' => (clone $baseQuery)->where('status', 'approved')->count(),
            'waiting_count' => (clone $baseQuery)->where('status', 'waiting_verification')->count(),
            'total_count' => (clone $baseQuery)->when($status !== '', fn ($q) => $q->where('status', $status))->count(),
        ];

        $payments = (clone $baseQuery)
            ->with(['order.customer', 'bankAccount'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest('submitted_at')
            ->paginate(15)
            ->withQueryString();

        $orders = Order::with('customer')
            ->latest()
            ->limit(100)
            ->get();

        $allBanks = BankAccount::orderBy('bank_name')->get();
        $banks = $allBanks->where('is_active', true)->values();

        return view('admin.payments.index', compact(
            'payments',
            'orders',
            'banks',
            'allBanks',
            'summary',
            'search',
            'status',
            'bankAccountId',
            'month'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'bank_account_id' => ['nullable', 'exists:bank_accounts,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'status' => ['required', 'in:waiting_verification,approved,rejected'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'order_id.required' => 'Pilih pesanan terlebih dahulu.',
            'proof.required' => 'File bukti pembayaran wajib diunggah.',
        ]);

        $order = Order::findOrFail($validated['order_id']);
        $path = $request->file('proof')->store('payment-proofs', 'public');

        DB::transaction(function () use ($order, $validated, $path): void {
            Payment::create([
                'order_id' => $order->id,
                'bank_account_id' => $validated['bank_account_id'] ?? null,
                'amount' => $validated['amount'],
                'proof_path' => $path,
                'status' => $validated['status'],
                'submitted_at' => now(),
                'verified_at' => $validated['status'] === 'waiting_verification' ? null : now(),
            ]);

            $orderUpdates = ['payment_status' => $validated['status']];
            if ($validated['status'] === 'approved') {
                $orderUpdates['production_status'] = $order->production_status === 'completed' ? 'completed' : 'processing';
                $orderUpdates['admin_confirmed_at'] = now();
            }
            $order->update($orderUpdates);
        });

        return back()->with('success', "Bukti pembayaran untuk pesanan {$order->order_number} berhasil diunggah.");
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

        return back()->with('success', 'Pembayaran ditolak.');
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

    public function destroy(Payment $payment): RedirectResponse
    {
        if (
            $payment->proof_path
            && ! str_starts_with($payment->proof_path, 'http')
            && ! str_starts_with($payment->proof_path, '/')
        ) {
            Storage::disk('public')->delete($payment->proof_path);
        }

        $payment->delete();

        return back()->with('success', 'Bukti pembayaran berhasil dihapus.');
    }
}
