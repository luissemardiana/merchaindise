<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomOrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');

        $customOrders = CustomOrder::query()
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $editingCustomOrder = $request->filled('edit')
            ? CustomOrder::find((int) $request->query('edit'))
            : null;

        return view('admin.custom-orders.index', compact('customOrders', 'status', 'editingCustomOrder'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_key' => ['required', 'string', 'max:20'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:consultation,quoted,confirmed,completed'],
            'details' => ['nullable', 'string'],
        ]);

        CustomOrder::create($validated);

        return back()->with('success', 'Data custom order berhasil ditambahkan.');
    }

    public function update(Request $request, CustomOrder $customOrder): RedirectResponse
    {
        $validated = $request->validate([
            'category_key' => ['required', 'string', 'max:20'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:consultation,quoted,confirmed,completed'],
            'details' => ['nullable', 'string'],
        ]);

        $customOrder->update($validated);

        return redirect()
            ->route('admin.custom-orders.index')
            ->with('success', 'Data custom order berhasil diperbarui.');
    }

    public function destroy(CustomOrder $customOrder): RedirectResponse
    {
        $customOrder->delete();

        return back()->with('success', 'Data custom order berhasil dihapus.');
    }
}
