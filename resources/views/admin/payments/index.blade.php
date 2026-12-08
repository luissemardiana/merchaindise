@extends('admin.layouts.app')

@section('title', 'Riwayat Pembayaran')

@section('content')
<div class="adm-page-head">
    <div>
        <h2>Riwayat &amp; Rekap Pembayaran</h2>
        <p>Pantau total uang masuk, arsip bukti transfer per rekening bank, dan unggah bukti bayar dari WhatsApp.</p>
    </div>
</div>

<section class="adm-stats-grid" aria-label="Ringkasan pembayaran">
    <div class="adm-stat-card">
        <span class="adm-stat-label">Total Uang Masuk</span>
        <strong class="adm-stat-value">Rp {{ number_format($summary['approved_total'], 0, ',', '.') }}</strong>
        <span class="adm-stat-sub">Pembayaran disetujui{{ $month !== '' ? ' · ' . $month : '' }}</span>
    </div>

    <div class="adm-stat-card">
        <span class="adm-stat-label">Transaksi Disetujui</span>
        <strong class="adm-stat-value">{{ $summary['approved_count'] }}</strong>
        <span class="adm-stat-sub">Terverifikasi lunas</span>
    </div>

    <div class="adm-stat-card {{ $summary['waiting_count'] > 0 ? 'adm-stat-card--alert' : '' }}">
        <span class="adm-stat-label">Menunggu Verifikasi</span>
        <strong class="adm-stat-value">{{ $summary['waiting_count'] }}</strong>
        <span class="adm-stat-sub">Perlu dicek admin</span>
    </div>

    <div class="adm-stat-card">
        <span class="adm-stat-label">Total Catatan</span>
        <strong class="adm-stat-value">{{ $summary['total_count'] }}</strong>
        <span class="adm-stat-sub">Bukti bayar sesuai filter</span>
    </div>
</section>

<section class="adm-card" style="margin-bottom:20px;">
    <div class="adm-card-head">
        <h3>Upload Bukti Pembayaran</h3>
    </div>

    @if($orders->isEmpty())
        <div class="adm-empty" style="padding:18px 14px;">Belum ada pesanan yang dapat diunggah bukti pembayarannya.</div>
    @else
        <form action="{{ route('admin.payments.store') }}" method="POST" enctype="multipart/form-data" class="adm-form-stack">
            @csrf

            <div class="adm-form-grid adm-form-grid--2">
                <div class="adm-field">
                    <label for="upload-order-id" class="adm-label">Pesanan</label>
                    <select id="upload-order-id" name="order_id" class="adm-select" required>
                        <option value="">-- Pilih Pesanan --</option>
                        @foreach($orders as $ord)
                            <option
                                value="{{ $ord->id }}"
                                data-total="{{ (int) $ord->total }}"
                                @selected((string) old('order_id') === (string) $ord->id)
                            >
                                {{ $ord->order_number }} &middot; {{ $ord->customer?->full_name ?? 'Tanpa Nama' }} (Rp {{ number_format((float) $ord->total, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="adm-field">
                    <label for="upload-bank-id" class="adm-label">Rekening Tujuan</label>
                    <select id="upload-bank-id" name="bank_account_id" class="adm-select">
                        <option value="">-- Pilih Rekening (Opsional) --</option>
                        @foreach($banks as $bank)
                            <option value="{{ $bank->id }}" @selected((string) old('bank_account_id') === (string) $bank->id)>
                                {{ $bank->bank_name }} - {{ $bank->account_number }} (a.n. {{ $bank->account_name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="adm-field">
                    <label for="upload-amount" class="adm-label">Nominal Transfer (Rp)</label>
                    <input id="upload-amount" type="number" name="amount" value="{{ old('amount') }}" min="1" step="1000" required placeholder="Otomatis mengikuti total pesanan" class="adm-input">
                </div>

                <div class="adm-field">
                    <label for="upload-status" class="adm-label">Status Pembayaran</label>
                    @php $uploadStatus = old('status', 'approved'); @endphp
                    <select id="upload-status" name="status" class="adm-select" required>
                        <option value="approved" @selected($uploadStatus === 'approved')>Disetujui (Lunas &amp; Diproses)</option>
                        <option value="waiting_verification" @selected($uploadStatus === 'waiting_verification')>Menunggu Verifikasi</option>
                        <option value="rejected" @selected($uploadStatus === 'rejected')>Ditolak</option>
                    </select>
                </div>

                <div class="adm-field adm-col-full">
                    <label for="upload-proof" class="adm-label">File Bukti Transfer (JPG, PNG, WEBP, atau PDF &middot; Maks. 5MB)</label>
                    <input id="upload-proof" type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf" required class="adm-input adm-file">
                </div>
            </div>

            <div class="adm-form-actions">
                <button type="submit" class="adm-btn">
                    <x-admin-icon name="plus" />
                    <span>Simpan Bukti Pembayaran</span>
                </button>
            </div>
        </form>
    @endif
</section>

<section class="adm-card">
    <form method="GET" action="{{ route('admin.payments.index') }}" class="adm-filter-bar adm-filter-bar--4">
        <input
            type="search"
            name="q"
            value="{{ $search }}"
            placeholder="Cari no. pesanan atau nama pembeli..."
            class="adm-input"
            aria-label="Cari pembayaran"
        >
        <select name="bank_account_id" class="adm-select" aria-label="Filter rekening bank">
            <option value="">Semua Rekening</option>
            @foreach($allBanks as $bank)
                <option value="{{ $bank->id }}" @selected((string) $bankAccountId === (string) $bank->id)>
                    {{ $bank->bank_name }} - {{ $bank->account_number }}
                </option>
            @endforeach
        </select>
        <select name="status" class="adm-select" aria-label="Filter status verifikasi">
            <option value="">Semua Status</option>
            <option value="approved" @selected($status === 'approved')>Disetujui</option>
            <option value="waiting_verification" @selected($status === 'waiting_verification')>Menunggu Verifikasi</option>
            <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
        </select>
        <input
            type="month"
            name="month"
            value="{{ $month }}"
            class="adm-input"
            aria-label="Filter bulan pembayaran"
        >
        <div class="adm-filter-actions">
            <button type="submit" class="adm-btn adm-btn--ink">
                <x-admin-icon name="filter" />
                <span>Filter</span>
            </button>
            @if($search !== '' || $status !== '' || $bankAccountId !== '' || $month !== '')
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
                        <th>Diunggah</th>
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
                                        <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" data-confirm="Tolak pembayaran ini?" data-confirm-title="Tolak Pembayaran" data-confirm-cta="Ya, Tolak" data-confirm-tone="danger">
                                            @csrf
                                            <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">
                                                <x-admin-icon name="x" />
                                                <span>Tolak</span>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" data-confirm="Hapus bukti pembayaran ini?" data-confirm-title="Hapus Bukti Pembayaran" data-confirm-cta="Ya, Hapus" data-confirm-tone="danger">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn--outline adm-btn--sm">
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

@push('scripts')
<script>
    (function () {
        const orderSelect = document.getElementById('upload-order-id');
        const amountInput = document.getElementById('upload-amount');
        if (!orderSelect || !amountInput) return;

        function syncAmount() {
            const opt = orderSelect.options[orderSelect.selectedIndex];
            if (opt && opt.dataset.total) {
                amountInput.value = opt.dataset.total;
            }
        }

        orderSelect.addEventListener('change', syncAmount);
    })();
</script>
@endpush
