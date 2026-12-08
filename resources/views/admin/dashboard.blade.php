@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="adm-page-head">
    <div>
        <h2>Ringkasan Toko</h2>
        <p>Pantau verifikasi pembayaran, progres produksi, dan katalog MBAUNIFORM.</p>
    </div>
    <div class="adm-btn-group">
        <a href="{{ route('admin.products.create') }}" class="adm-btn">
            <x-admin-icon name="plus" />
            <span>Tambah Produk</span>
        </a>
        <a href="{{ route('admin.payments.index', ['status' => 'waiting_verification']) }}" class="adm-btn adm-btn--outline">
            <x-admin-icon name="eye" />
            <span>Cek Bukti Transfer</span>
        </a>
    </div>
</div>

<section class="adm-stats-grid" aria-label="Statistik utama">
    <a href="{{ route('admin.payments.index', ['status' => 'waiting_verification']) }}" class="adm-stat-card {{ $stats['waiting_verification'] > 0 ? 'adm-stat-card--alert' : '' }}">
        <span class="adm-stat-label">Menunggu Verifikasi</span>
        <strong class="adm-stat-value">{{ $stats['waiting_verification'] }}</strong>
        <span class="adm-stat-sub">Bukti transfer perlu dicek</span>
    </a>

    <a href="{{ route('admin.orders.index') }}" class="adm-stat-card">
        <span class="adm-stat-label">Pesanan Aktif</span>
        <strong class="adm-stat-value">{{ $stats['active_orders'] }}</strong>
        <span class="adm-stat-sub">Status dibuat &amp; diproses</span>
    </a>

    <a href="{{ route('admin.orders.index', ['production_status' => 'completed']) }}" class="adm-stat-card">
        <span class="adm-stat-label">Pesanan Selesai</span>
        <strong class="adm-stat-value">{{ $stats['completed_orders'] }}</strong>
        <span class="adm-stat-sub">Produksi selesai</span>
    </a>

    <div class="adm-stat-card">
        <span class="adm-stat-label">Pendapatan Disetujui</span>
        <strong class="adm-stat-value">Rp {{ number_format($stats['approved_revenue'], 0, ',', '.') }}</strong>
        <span class="adm-stat-sub">{{ $stats['total_products'] }} produk &middot; {{ $stats['open_custom_orders'] }} custom aktif</span>
    </div>
</section>

@if($pendingPayments->isNotEmpty())
    <section class="adm-card" aria-labelledby="pending-pay-heading">
        <div class="adm-card-head">
            <h3 id="pending-pay-heading">Menunggu Verifikasi Pembayaran</h3>
            <a href="{{ route('admin.payments.index', ['status' => 'waiting_verification']) }}" class="adm-btn adm-btn--outline adm-btn--sm">Lihat Semua</a>
        </div>

        <div class="adm-table-scroll">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pembeli</th>
                        <th>Bank</th>
                        <th>Nominal</th>
                        <th>Dikirim</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingPayments as $payment)
                        <tr>
                            <td>
                                @if($payment->order)
                                    <a href="{{ route('admin.orders.show', $payment->order) }}" class="adm-link">
                                        {{ $payment->order->order_number }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $payment->order?->customer?->full_name ?? '-' }}</td>
                            <td>{{ $payment->bankAccount?->bank_name ?? '-' }}</td>
                            <td class="adm-num"><strong>Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</strong></td>
                            <td class="adm-muted adm-num">{{ $payment->submitted_at?->format('d M Y H:i') ?? '-' }}</td>
                            <td>
                                <div class="adm-btn-group">
                                    @if($payment->proof_path)
                                        <a href="{{ asset('storage/' . ltrim((string) $payment->proof_path, '/')) }}" target="_blank" rel="noopener" class="adm-btn adm-btn--outline adm-btn--sm">
                                            <x-admin-icon name="eye" />
                                            <span>Bukti</span>
                                        </a>
                                    @endif
                                    <form action="{{ route('admin.payments.approve', $payment) }}" method="POST" data-confirm="Setujui pembayaran ini? Status pesanan akan otomatis berubah menjadi diproses." data-confirm-title="Setujui Pembayaran" data-confirm-cta="Ya, Setujui" data-confirm-tone="success">
                                        @csrf
                                        <button type="submit" class="adm-btn adm-btn--success adm-btn--sm">
                                            <x-admin-icon name="check" />
                                            <span>Setujui</span>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" data-confirm="Tolak pembayaran ini? Pembeli dapat mengunggah ulang bukti transfer." data-confirm-title="Tolak Pembayaran" data-confirm-cta="Ya, Tolak" data-confirm-tone="danger">
                                        @csrf
                                        <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">
                                            <x-admin-icon name="x" />
                                            <span>Tolak</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endif

<section class="adm-card" aria-labelledby="latest-orders-heading">
    <div class="adm-card-head">
        <h3 id="latest-orders-heading">Pesanan Terbaru</h3>
        <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn--outline adm-btn--sm">Semua Pesanan</a>
    </div>

    @if($latestOrders->isEmpty())
        <div class="adm-empty">Belum ada pesanan masuk.</div>
    @else
        <div class="adm-table-scroll">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pembeli</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Produksi</th>
                        <th>Tanggal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($latestOrders as $order)
                        @php
                            $payMeta = match ($order->payment_status) {
                                'approved' => ['Disetujui', 'adm-badge--success'],
                                'waiting_verification' => ['Menunggu Verifikasi', 'adm-badge--warn'],
                                'rejected' => ['Ditolak', 'adm-badge--danger'],
                                default => ['Menunggu Pembayaran', ''],
                            };
                            $prodMeta = match ($order->production_status) {
                                'completed' => ['Selesai', 'adm-badge--success'],
                                'processing' => ['Diproses', 'adm-badge--info'],
                                default => ['Dibuat', ''],
                            };
                        @endphp
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>
                                {{ $order->customer?->full_name ?? '-' }}
                                @if($order->customer?->whatsapp)
                                    <div class="adm-muted">{{ $order->customer->whatsapp }}</div>
                                @endif
                            </td>
                            <td class="adm-num"><strong>Rp {{ number_format((float) $order->total, 0, ',', '.') }}</strong></td>
                            <td><span class="adm-badge {{ $payMeta[1] }}">{{ $payMeta[0] }}</span></td>
                            <td><span class="adm-badge {{ $prodMeta[1] }}">{{ $prodMeta[0] }}</span></td>
                            <td class="adm-muted adm-num">{{ $order->created_at?->format('d M Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="adm-btn adm-btn--outline adm-btn--sm">
                                    <x-admin-icon name="eye" />
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
