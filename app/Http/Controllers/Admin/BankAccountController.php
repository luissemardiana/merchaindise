<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BankAccountController extends Controller
{
    public function index(Request $request): View
    {
        $bankAccounts = BankAccount::orderByDesc('is_active')->orderBy('bank_name')->get();
        $editingBank = $request->filled('edit')
            ? $bankAccounts->firstWhere('id', (int) $request->query('edit'))
            : null;

        return view('admin.bank-accounts.index', compact('bankAccounts', 'editingBank'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:80'],
            'account_name' => ['required', 'string', 'max:120'],
            'account_number' => ['required', 'string', 'max:60'],
        ]);

        BankAccount::create([
            ...$validated,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', "Rekening {$validated['bank_name']} berhasil ditambahkan.");
    }

    public function update(Request $request, BankAccount $bankAccount): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:80'],
            'account_name' => ['required', 'string', 'max:120'],
            'account_number' => ['required', 'string', 'max:60'],
        ]);

        $bankAccount->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.bank-accounts.index')
            ->with('success', "Rekening {$bankAccount->bank_name} berhasil diperbarui.");
    }

    public function destroy(BankAccount $bankAccount): RedirectResponse
    {
        $bank = $bankAccount->bank_name;
        $bankAccount->delete();

        return back()->with('success', "Rekening {$bank} berhasil dihapus.");
    }
}
