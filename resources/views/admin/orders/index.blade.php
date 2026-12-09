@extends('admin.layouts.app')

@section('title', 'Pesanan')

@section('content')
<div class="adm-page-head">
    <div>
        <h2>Daftar Pesanan</h2>
        <p>Kelola status pembayaran, ongkos kirim, biaya admin, dan pencatatan pesanan manual.</p>
    </div>
    <div class="adm-btn-group">
        <a href="{{ route('admin.orders.create') }}" class="adm-btn">
            <x-admin-icon name="plus" />
            <span>Tambah Pesanan Manual</span>
        </a>
    </div>
</div>

<section class="adm-card">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="adm-filter-bar adm-filter-bar--3">
        <input
            type="search"
            name="q"
            value="{{ $search }}"
            placeholder="Cari no. pesanan, nama, WA, atau program studi..."
            class="adm-input"
            aria-label="Cari pesanan"
        >
        <select name="payment_status" class="adm-select" aria-label="Filter status pembayaran">
            <option value="">Semua Pembayaran</option>
            <option value="waiting_payment" @selected($paymentStatus === 'waiting_payment')>Menunggu Pembayaran</option>
            <option value="waiting_verification" @selected($paymentStatus === 'waiting_verification')>Menunggu Verifikasi</option>
            <option value="approved" @selected($paymentStatus === 'approved')>Disetujui</option>
            <option value="rejected" @selected($paymentStatus === 'rejected')>Ditolak</option>
        </select>
        <select name="production_status" class="adm-select" aria-label="Filter status produksi">
            <option value="">Semua Produksi</option>
            <option value="created" @selected($productionStatus === 'created')>Dibuat</option>
            <option value="processing" @selected($productionStatus === 'processing')>Diproses</option>
            <option value="completed" @selected($productionStatus === 'completed')>Selesai</option>
        </select>
        <div class="adm-filter-actions">
            <button type="submit" class="adm-btn adm-btn--ink">
                <x-admin-icon name="filter" />
                <span>Filter</span>
            </button>
            @if($search !== '' || $paymentStatus !== '' || $productionStatus !== '')
                <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn--outline">
                    <x-admin-icon name="rotate" />
                    <span>Reset</span>
                </a>
            @endif
        </div>
    </form>

    @if($orders->isEmpty())
        <div class="adm-empty">Tidak ada pesanan yang cocok dengan filter saat ini.</div>
    @else
        <div class="adm-table-scroll">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pembeli</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Produksi</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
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
                            <td>
                                <strong>{{ $order->order_number }}</strong>
                                <div class="adm-muted">
                                    {{ ucfirst($order->category_key) }} &middot;
                                    {{ $order->shipping_option === \App\Models\Order::SHIPPING_DELIVERY ? 'Kirim Alamat' : 'Ambil MM UGM' }}
                                </div>
                            </td>
                            <td>
                                {{ $order->customer?->full_name ?? '-' }}
                                @if($order->customer?->study_program)
                                    <div class="adm-muted">{{ $order->customer->study_program }}</div>
                                @endif
                                @if($order->customer?->whatsapp)
                                    <div class="adm-muted">{{ $order->customer->whatsapp }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="adm-order-items-preview">
                                    <div class="adm-order-thumbs">
                                        @foreach($order->items->take(3) as $item)
                                            <img
                                                src="{{ $item->resolvedThumbnailUrl() }}"
                                                alt="{{ $item->product_name }}"
                                                title="{{ $item->product_name }} ({{ $item->selected_size_name }} × {{ $item->quantity }})"
                                                class="adm-order-item-thumb"
                                                width="34"
                                                height="34"
                                                loading="lazy"
                                            >
                                        @endforeach
                                        @if($order->items->count() > 3)
                                            <span class="adm-order-thumb-more">+{{ $order->items->count() - 3 }}</span>
                                        @endif
                                    </div>
                                    <span class="adm-num">{{ $order->items->sum('quantity') }} pcs</span>
                                </div>
                            </td>
                            <td class="adm-num"><strong>Rp {{ number_format((float) $order->total, 0, ',', '.') }}</strong></td>
                            <td><span class="adm-badge {{ $payMeta[1] }}">{{ $payMeta[0] }}</span></td>
                            <td><span class="adm-badge {{ $prodMeta[1] }}">{{ $prodMeta[0] }}</span></td>
                            <td class="adm-muted adm-num">{{ $order->created_at?->format('d M Y H:i') }}</td>
                            <td>
                                <div class="adm-btn-group">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="adm-btn adm-btn--outline adm-btn--sm">
                                        <x-admin-icon name="eye" />
                                        <span>Detail</span>
                                    </a>
                                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" data-confirm="Hapus pesanan {{ $order->order_number }}? Data pesanan akan dihapus permanen." data-confirm-title="Hapus Pesanan" data-confirm-cta="Ya, Hapus" data-confirm-tone="danger">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">
                                            <x-admin-icon name="trash" />
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="adm-pagination">
                <span>Menampilkan {{ $orders->firstItem() }}–{{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan</span>
                <div class="adm-pagination-links">
                    @if($orders->onFirstPage())
                        <span class="adm-btn adm-btn--outline adm-btn--sm" style="opacity:0.45;pointer-events:none;">&larr; Sebelumnya</span>
                    @else
                        <a href="{{ $orders->previousPageUrl() }}" class="adm-btn adm-btn--outline adm-btn--sm">&larr; Sebelumnya</a>
                    @endif
                    @if($orders->hasMorePages())
                        <a href="{{ $orders->nextPageUrl() }}" class="adm-btn adm-btn--outline adm-btn--sm">Berikutnya &rarr;</a>
                    @else
                        <span class="adm-btn adm-btn--outline adm-btn--sm" style="opacity:0.45;pointer-events:none;">Berikutnya &rarr;</span>
                    @endif
                </div>
            </div>
        @endif
    @endif
</section>
@endsection
