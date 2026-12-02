<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $waitingVerification = Payment::where('status', 'waiting_verification')->count();
        $activeOrders = Order::whereIn('production_status', ['created', 'processing'])->count();
        $completedOrders = Order::where('production_status', 'completed')->count();
        $approvedRevenue = (float) Order::where('payment_status', 'approved')->sum('total');

        return [
            Stat::make('Menunggu Verifikasi', $waitingVerification)
                ->description('Bukti bayar perlu dicek')
                ->color($waitingVerification > 0 ? 'warning' : 'gray'),
            Stat::make('Pesanan Aktif', $activeOrders)
                ->description('Status dibuat & diproses')
                ->color('info'),
            Stat::make('Pesanan Selesai', $completedOrders)
                ->description('Produksi selesai')
                ->color('success'),
            Stat::make('Pendapatan Disetujui', 'Rp ' . number_format($approvedRevenue, 0, ',', '.'))
                ->description('Total order terverifikasi')
                ->color('success'),
        ];
    }
}
