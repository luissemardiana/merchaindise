<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BankAccountController extends Controller
{
    public function index(Request $request): View
    {
        $bankAccounts = BankAccount::orderByDesc('is_active')
            ->orderedForDisplay()
            ->get();

        $editingBank = $request->filled('edit')
            ? $bankAccounts->firstWhere('id', (int) $request->query('edit'))
            : null;

        $requestedType = (string) $request->query('type', '');
        $defaultType = in_array($requestedType, [BankAccount::TYPE_BANK, BankAccount::TYPE_QRIS], true)
            ? $requestedType
            : BankAccount::TYPE_BANK;

        return view('admin.bank-accounts.index', compact('bankAccounts', 'editingBank', 'defaultType'));
    }

    public function store(Request $request): RedirectResponse
    {
        $paymentType = (string) $request->input('payment_type', BankAccount::TYPE_BANK);
        if (! in_array($paymentType, [BankAccount::TYPE_BANK, BankAccount::TYPE_QRIS], true)) {
            $paymentType = BankAccount::TYPE_BANK;
        }

        $isQris = $paymentType === BankAccount::TYPE_QRIS;

        $validated = $request->validate([
            'payment_type' => ['nullable', 'in:bank,qris'],
            'bank_name' => [$isQris ? 'nullable' : 'required', 'string', 'max:80'],
            'account_name' => ['required', 'string', 'max:120'],
            'account_number' => [$isQris ? 'nullable' : 'required', 'string', 'max:60'],
            'qris_image' => [$isQris ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'bank_name.required' => 'Nama bank wajib diisi.',
            'account_name.required' => $isQris ? 'Nama merchant QRIS wajib diisi.' : 'Atas nama rekening wajib diisi.',
            'account_number.required' => 'Nomor rekening wajib diisi.',
            'qris_image.required' => 'Gambar QRIS wajib diunggah.',
            'qris_image.image' => 'File QRIS harus berupa gambar (JPG, PNG, atau WEBP).',
        ]);

        $bankName = trim((string) ($validated['bank_name'] ?? ''));
        if ($isQris && $bankName === '') {
            $bankName = 'QRIS';
        }

        $accountNumber = trim((string) ($validated['account_number'] ?? ''));
        $qrisPath = $isQris && $request->hasFile('qris_image')
            ? $request->file('qris_image')->store('qris', 'public')
            : null;

        BankAccount::create([
            'payment_type' => $paymentType,
            'bank_name' => $bankName,
            'account_name' => trim((string) $validated['account_name']),
            'account_number' => $accountNumber !== '' ? $accountNumber : null,
            'qris_image_path' => $qrisPath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $label = $isQris ? "QRIS {$bankName}" : "Rekening {$bankName}";

        return redirect()
            ->route('admin.bank-accounts.index')
            ->with('success', "{$label} berhasil ditambahkan.");
    }

    public function update(Request $request, BankAccount $bankAccount): RedirectResponse
    {
        $paymentType = (string) $request->input('payment_type', $bankAccount->payment_type ?: BankAccount::TYPE_BANK);
        if (! in_array($paymentType, [BankAccount::TYPE_BANK, BankAccount::TYPE_QRIS], true)) {
            $paymentType = BankAccount::TYPE_BANK;
        }

        $isQris = $paymentType === BankAccount::TYPE_QRIS;
        $needsQrisImage = $isQris && ! $bankAccount->qris_image_path;

        $validated = $request->validate([
            'payment_type' => ['nullable', 'in:bank,qris'],
            'bank_name' => [$isQris ? 'nullable' : 'required', 'string', 'max:80'],
            'account_name' => ['required', 'string', 'max:120'],
            'account_number' => [$isQris ? 'nullable' : 'required', 'string', 'max:60'],
            'qris_image' => [$needsQrisImage ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'bank_name.required' => 'Nama bank wajib diisi.',
            'account_name.required' => $isQris ? 'Nama merchant QRIS wajib diisi.' : 'Atas nama rekening wajib diisi.',
            'account_number.required' => 'Nomor rekening wajib diisi.',
            'qris_image.required' => 'Gambar QRIS wajib diunggah.',
            'qris_image.image' => 'File QRIS harus berupa gambar (JPG, PNG, atau WEBP).',
        ]);

        $bankName = trim((string) ($validated['bank_name'] ?? ''));
        if ($isQris && $bankName === '') {
            $bankName = 'QRIS';
        }

        $accountNumber = trim((string) ($validated['account_number'] ?? ''));
        $qrisPath = $bankAccount->qris_image_path;

        if ($isQris) {
            if ($request->hasFile('qris_image')) {
                $this->deleteStoredQrisImage($bankAccount->qris_image_path);
                $qrisPath = $request->file('qris_image')->store('qris', 'public');
            }
        } else {
            $this->deleteStoredQrisImage($bankAccount->qris_image_path);
            $qrisPath = null;
        }

        $bankAccount->update([
            'payment_type' => $paymentType,
            'bank_name' => $bankName,
            'account_name' => trim((string) $validated['account_name']),
            'account_number' => $accountNumber !== '' ? $accountNumber : null,
            'qris_image_path' => $qrisPath,
            'is_active' => $request->boolean('is_active'),
        ]);

        $label = $isQris ? "QRIS {$bankAccount->bank_name}" : "Rekening {$bankAccount->bank_name}";

        return redirect()
            ->route('admin.bank-accounts.index')
            ->with('success', "{$label} berhasil diperbarui.");
    }

    public function destroy(BankAccount $bankAccount): RedirectResponse
    {
        $label = $bankAccount->isQris()
            ? "QRIS {$bankAccount->bank_name}"
            : "Rekening {$bankAccount->bank_name}";

        $this->deleteStoredQrisImage($bankAccount->qris_image_path);
        $bankAccount->delete();

        return redirect()
            ->route('admin.bank-accounts.index')
            ->with('success', "{$label} berhasil dihapus.");
    }

    private function deleteStoredQrisImage(?string $path): void
    {
        if (
            $path
            && ! str_starts_with($path, 'http://')
            && ! str_starts_with($path, 'https://')
            && ! str_starts_with($path, '/')
        ) {
            Storage::disk('public')->delete($path);
        }
    }
}
