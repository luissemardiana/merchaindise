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
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $customOrders = CustomOrder::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('whatsapp', 'like', "%{$search}%")
                        ->orWhere('details', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'active' => CustomOrder::whereIn('status', ['consultation', 'quoted'])->count(),
            'confirmed' => CustomOrder::where('status', 'confirmed')->count(),
            'completed' => CustomOrder::where('status', 'completed')->count(),
        ];

        $editingCustomOrder = $request->filled('edit')
            ? CustomOrder::find((int) $request->query('edit'))
            : null;

        return view('admin.custom-orders.index', compact(
            'customOrders',
            'search',
            'status',
            'counts',
            'editingCustomOrder'
        ));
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
