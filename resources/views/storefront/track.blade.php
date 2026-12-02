@extends('layouts.app')

@section('title', 'Lacak Pesanan')

@section('content')
<main class="tw-page-wrap">
    <section class="tw-page-banner tw-reveal" aria-labelledby="track-title">
        <h1 id="track-title">Lacak Pesanan</h1>
        <p>Masukkan nomor pesananmu untuk memantau status pembayaran dan progres produksi secara langsung.</p>
    </section>

    <div class="tw-track-wrap">
        <form action="{{ route('track') }}" method="GET" class="tw-track-search" role="search" aria-label="Cari nomor pesanan">
            <label for="track-order-input" class="sr-only">Nomor Pesanan</label>
            <input
                id="track-order-input"
                type="text"
                name="order"
                value="{{ $orderNumber }}"
                placeholder="Masukkan nomor pesanan (mis. TW-...)"
                required
                class="tw-form-control"
            >
            <button type="submit" class="tw-btn-dark">Cari Pesanan</button>
        </form>

        @if($orderNumber && !$order)
            <div role="status" style="background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;padding:16px 18px;border-radius:14px;font-size:0.9375rem;">
                Pesanan dengan nomor <strong>{{ $orderNumber }}</strong> tidak ditemukan. Periksa kembali nomor pesananmu.
            </div>
        @elseif($order)
            @php
                $paymentLabels = [
                    'waiting_payment' => ['Menunggu Pembayaran', 'tw-status-badge--warn'],
                    'waiting_verification' => ['Menunggu Verifikasi', 'tw-status-badge--info'],
                    'approved' => ['Disetujui', 'tw-status-badge--success'],
                    'rejected' => ['Ditolak', 'tw-status-badge--danger'],
                ];
                $productionLabels = [
                    'created' => ['Dibuat', ''],
                    'processing' => ['Diproses', 'tw-status-badge--info'],
                    'completed' => ['Selesai', 'tw-status-badge--success'],
                ];
                [$payLabel, $payClass] = $paymentLabels[$order->payment_status] ?? [$order->payment_status, ''];
                [$prodLabel, $prodClass] = $productionLabels[$order->production_status] ?? [$order->production_status, ''];
            @endphp

            <section class="tw-checkout-card" aria-label="Detail Pesanan {{ $order->order_number }}">
                <div class="tw-track-meta-grid">
                    <div>
                        <p class="tw-track-meta-label">No. Pesanan</p>
                        <p class="tw-track-meta-value">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p class="tw-track-meta-label">Status Pembayaran</p>
                        <span class="tw-status-badge {{ $payClass }}">{{ $payLabel }}</span>
                    </div>
                    <div>
                        <p class="tw-track-meta-label">Status Produksi</p>
                        <span class="tw-status-badge {{ $prodClass }}">{{ $prodLabel }}</span>
                    </div>
                </div>

                <h2>Rincian Item</h2>
                <div class="tw-summary-list">
                    @foreach($order->items as $item)
                        <div class="tw-summary-row">
                            <span>{{ $item->product_name }} ({{ $item->selected_size_name }}) &times; {{ $item->quantity }}</span>
                            <strong>Rp {{ number_format((float) $item->unit_price * $item->quantity, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                </div>

                <div class="tw-summary-total">
                    <span>Total</span>
                    <span>Rp {{ number_format((float) $order->total, 0, ',', '.') }}</span>
                </div>

                @if(in_array($order->payment_status, ['waiting_payment', 'rejected'], true))
                    <div class="tw-track-actions">
                        <span style="font-size:0.875rem;color:var(--tw-muted);">
                            @if($order->payment_status === 'rejected')
                                Bukti pembayaran sebelumnya ditolak. Silakan unggah ulang bukti transfer yang valid.
                            @else
                                Belum mengunggah bukti transfer?
                            @endif
                        </span>
                        <a href="{{ route('payment.proof', $order->order_number) }}" class="tw-btn-dark">
                            Upload Bukti Bayar
                        </a>
                    </div>
                @endif
            </section>
        @endif
    </div>
</main>
@endsection
