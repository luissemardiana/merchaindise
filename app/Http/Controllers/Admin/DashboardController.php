<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'waiting_verification' => Payment::where('status', 'waiting_verification')->count(),
            'active_orders' => Order::whereIn('production_status', ['created', 'processing'])->count(),
            'completed_orders' => Order::where('production_status', 'completed')->count(),
            'approved_revenue' => (float) Order::where('payment_status', 'approved')->sum('total'),
            'total_products' => Product::count(),
            'open_custom_orders' => CustomOrder::whereIn('status', ['consultation', 'quoted'])->count(),
        ];

        $latestOrders = Order::with('customer')
            ->latest()
            ->limit(8)
            ->get();

        $pendingPayments = Payment::with(['order.customer', 'bankAccount'])
            ->where('status', 'waiting_verification')
            ->latest('submitted_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestOrders', 'pendingPayments'));
    }
}
