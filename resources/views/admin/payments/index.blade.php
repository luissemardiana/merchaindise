@extends('admin.layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="adm-page-head">
    <div>
        <h2>Verifikasi Pembayaran</h2>
        <p>Periksa bukti transfer pembeli dan setujui atau tolak pembayaran secara langsung.</p>
    </div>
</div>

<section class="adm-card">
    <form method="GET" action="{{ route('admin.payments.index') }}" class="adm-filter-bar">
        <input
            type="search"
            name="q"
            value="{{ $search }}"
            placeholder="Cari no. pesanan atau nama pembeli..."
            class="adm-input"
            aria-label="Cari pembayaran"
        >
        <select name="status" class="adm-select" aria-label="Filter status verifikasi">
            <option value="">Semua Status</option>
            <option value="waiting_verification" @selected($status === 'waiting_verification')>Menunggu Verifikasi</option>
            <option value="approved" @selected($status === 'approved')>Disetujui</option>
            <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
        </select>
        <div class="adm-filter-actions">
            <button type="submit" class="adm-btn adm-btn--ink">
                <x-admin-icon name="filter" />
                <span>Filter</span>
            </button>
            @if($search !== '' || $status !== '')
                <a href="{{ route('admin.payments.index') }}" class="adm-btn adm-btn--outline">
                    <x-admin-icon name="rotate" />
                    <span>Reset</span>
                </a>
            @endif
        </div>
    </form>

    @if($payments->isEmpty())
        <div class="adm-empty">Belum ada data bukti pembayaran yang sesuai filter.</div>
    @else
        <div class="adm-table-scroll">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pembeli</th>
                        <th>Bank Tujuan</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Dikirim</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                        @php
                            $badge = match ($payment->status) {
                                'approved' => ['Disetujui', 'adm-badge--success'],
                                'waiting_verification' => ['Menunggu Verifikasi', 'adm-badge--warn'],
                                'rejected' => ['Ditolak', 'adm-badge--danger'],
                                default => [$payment->status, ''],
                            };
                        @endphp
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
                            <td><span class="adm-badge {{ $badge[1] }}">{{ $badge[0] }}</span></td>
                            <td class="adm-muted adm-num">{{ $payment->submitted_at?->format('d M Y H:i') ?? '-' }}</td>
                            <td>
                                <div class="adm-btn-group">
                                    @if($payment->proof_path)
                                        <a href="{{ asset('storage/' . ltrim((string) $payment->proof_path, '/')) }}" target="_blank" rel="noopener" class="adm-btn adm-btn--outline adm-btn--sm">
                                            <x-admin-icon name="eye" />
                                            <span>Lihat Bukti</span>
                                        </a>
                                    @endif
                                    @if($payment->status !== 'approved')
                                        <form action="{{ route('admin.payments.approve', $payment) }}" method="POST" data-confirm="Setujui pembayaran ini? Status pesanan akan otomatis berubah menjadi diproses." data-confirm-title="Setujui Pembayaran" data-confirm-cta="Ya, Setujui" data-confirm-tone="success">
                                            @csrf
                                            <button type="submit" class="adm-btn adm-btn--success adm-btn--sm">
                                                <x-admin-icon name="check" />
                                                <span>Setujui</span>
                                            </button>
                                        </form>
                                    @endif
                                    @if($payment->status !== 'rejected')
                                        <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" data-confirm="Tolak pembayaran ini? Pembeli dapat mengunggah ulang bukti transfer." data-confirm-title="Tolak Pembayaran" data-confirm-cta="Ya, Tolak" data-confirm-tone="danger">
                                            @csrf
                                            <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">
                                                <x-admin-icon name="x" />
                                                <span>Tolak</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div class="adm-pagination">
                <span>Menampilkan {{ $payments->firstItem() }}–{{ $payments->lastItem() }} dari {{ $payments->total() }} pembayaran</span>
                <div class="adm-pagination-links">
                    @if($payments->onFirstPage())
                        <span class="adm-btn adm-btn--outline adm-btn--sm" style="opacity:0.45;pointer-events:none;">&larr; Sebelumnya</span>
                    @else
                        <a href="{{ $payments->previousPageUrl() }}" class="adm-btn adm-btn--outline adm-btn--sm">&larr; Sebelumnya</a>
                    @endif
                    @if($payments->hasMorePages())
                        <a href="{{ $payments->nextPageUrl() }}" class="adm-btn adm-btn--outline adm-btn--sm">Berikutnya &rarr;</a>
                    @else
                        <span class="adm-btn adm-btn--outline adm-btn--sm" style="opacity:0.45;pointer-events:none;">Berikutnya &rarr;</span>
                    @endif
                </div>
            </div>
        @endif
    @endif
</section>
@endsection
