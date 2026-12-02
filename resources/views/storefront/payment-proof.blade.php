@extends('layouts.app')

@section('title', 'Pembayaran Pesanan')

@section('content')
<main class="tw-page-wrap">
    <a href="{{ route('shop') }}" class="tw-back-link">&larr; Kembali ke Koleksi</a>

    @php
        $alreadySubmitted = in_array($order->payment_status, ['waiting_verification', 'approved'], true);
        $bannerModifier = match ($order->payment_status) {
            'waiting_verification', 'approved' => 'tw-page-banner--success',
            'rejected' => 'tw-page-banner--danger',
            default => 'tw-page-banner--pending',
        };
        $paymentStatusLabel = match ($order->payment_status) {
            'waiting_payment' => 'Menunggu Pembayaran',
            'waiting_verification' => 'Menunggu Verifikasi Admin',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak (Perlu Upload Ulang)',
            default => $order->payment_status,
        };
        $productionStatusLabel = match ($order->production_status) {
            'created' => 'Dibuat',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
            default => $order->production_status,
        };

        $waLines = [
            'Halo Admin MBAUNIFORM, saya sudah mengirim bukti pembayaran.',
            "No. Pesanan: {$order->order_number}",
            'Nama: ' . ($order->customer?->full_name ?? '-'),
            'WhatsApp: ' . ($order->customer?->whatsapp ?? '-'),
            'Pesanan:',
        ];
        foreach ($order->items as $item) {
            $itemLine = "- {$item->product_name} ({$item->selected_size_name}";
            if (!empty($item->selected_variant)) {
                $itemLine .= ", {$item->selected_variant}";
            }
            if (!empty($item->selected_motif)) {
                $itemLine .= ", {$item->selected_motif}";
            }
            $itemLine .= ") x {$item->quantity}";
            $waLines[] = $itemLine;
        }
        $waLines[] = 'Total: Rp ' . number_format((float) $order->total, 0, ',', '.');
        $waMessage = rawurlencode(implode("\n", $waLines));
    @endphp

    <section class="tw-page-banner tw-reveal {{ $bannerModifier }}" aria-labelledby="payment-title">
        @if($order->payment_status === 'approved')
            <h1 id="payment-title">Pembayaran Disetujui</h1>
            <p>Pembayaran untuk pesanan <strong>{{ $order->order_number }}</strong> telah terverifikasi dan pesananmu sedang diproses.</p>
        @elseif($alreadySubmitted)
            <h1 id="payment-title">Bukti Pembayaran Terkirim</h1>
            <p>Terima kasih! Bukti pembayaran untuk pesanan <strong>{{ $order->order_number }}</strong> sudah kami terima dan sedang menunggu verifikasi admin.</p>
        @elseif($order->payment_status === 'rejected')
            <h1 id="payment-title">Bukti Pembayaran Ditolak</h1>
            <p>Bukti pembayaran untuk pesanan <strong>{{ $order->order_number }}</strong> belum sesuai. Silakan unggah ulang bukti transfer yang benar.</p>
        @else
            <h1 id="payment-title">Pembayaran Pesanan</h1>
            <p>Selesaikan transfer untuk pesanan <strong>{{ $order->order_number }}</strong> ke salah satu rekening resmi kami, lalu unggah bukti pembayarannya.</p>
        @endif
    </section>

    @if($errors->any())
        <div role="alert" style="background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;padding:14px 18px;border-radius:14px;margin-bottom:20px;font-size:0.9rem;">
            <strong>Periksa kembali data pembayaranmu:</strong>
            <ul style="margin:6px 0 0 18px;padding:0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="tw-checkout-grid">
        @if($alreadySubmitted)
            <div class="tw-checkout-card">
                <h2>{{ $order->payment_status === 'approved' ? 'Pembayaran Terverifikasi' : 'Menunggu Verifikasi Admin' }}</h2>
                <p style="color:var(--tw-muted);margin:0 0 16px;line-height:1.6;">
                    @if($order->payment_status === 'approved')
                        Pesanan <strong>{{ $order->order_number }}</strong> sudah dikonfirmasi. Tim kami sedang memproses pesananmu dan akan menghubungi melalui WhatsApp.
                    @else
                        Bukti transfer untuk pesanan <strong>{{ $order->order_number }}</strong> sudah berhasil diunggah. Simpan nomor pesanan atau bookmark halaman ini, lalu kirim konfirmasi ke WhatsApp admin agar kamu punya rekap pesananmu.
                    @endif
                </p>

                <div class="tw-summary-list" style="margin-bottom:18px;">
                    <div class="tw-summary-row">
                        <span>Nomor Pesanan</span>
                        <span style="display:inline-flex;align-items:center;gap:8px;">
                            <strong>{{ $order->order_number }}</strong>
                            <button
                                type="button"
                                class="tw-copy-btn"
                                data-copy-account="{{ $order->order_number }}"
                                aria-label="Salin nomor pesanan {{ $order->order_number }}"
                            >
                                Salin
                            </button>
                        </span>
                    </div>
                    <div class="tw-summary-row">
                        <span>Status Pembayaran</span>
                        <strong>{{ $paymentStatusLabel }}</strong>
                    </div>
                    <div class="tw-summary-row">
                        <span>Status Produksi</span>
                        <strong>{{ $productionStatusLabel }}</strong>
                    </div>
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:12px;">
                    <a href="https://wa.me/{{ rawurlencode($whatsappNumber) }}?text={{ $waMessage }}" target="_blank" rel="noopener" class="tw-btn-dark">
                        Konfirmasi via WhatsApp
                    </a>
                    <a href="{{ route('shop') }}" class="tw-btn-outline">
                        Kembali ke Koleksi
                    </a>
                </div>
            </div>
        @else
        <form action="{{ route('payment.proof.submit', $order->order_number) }}" method="POST" enctype="multipart/form-data" class="tw-checkout-card">
            @csrf
            <h2>Upload Bukti Pembayaran</h2>

            <div class="tw-form-group">
                <label for="bank_account_id" class="tw-form-label">Bank Tujuan</label>
                <select id="bank_account_id" name="bank_account_id" class="tw-form-control">
                    @foreach($banks as $bank)
                        <option value="{{ $bank->id }}" @selected((string) old('bank_account_id') === (string) $bank->id)>
                            {{ $bank->bank_name }} - {{ $bank->account_number }} (a.n. {{ $bank->account_name }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="tw-form-group">
                <label for="amount" class="tw-form-label">Nominal Transfer (Rp)</label>
                <input
                    id="amount"
                    type="number"
                    name="amount"
                    value="{{ old('amount', (int) $order->total) }}"
                    min="1"
                    required
                    class="tw-form-control"
                >
            </div>

            <div class="tw-form-group">
                <label for="proof" class="tw-form-label">Bukti Transfer (JPG, PNG, atau PDF &middot; Maks. 5MB)</label>
                <input
                    id="proof"
                    type="file"
                    name="proof"
                    accept=".jpg,.jpeg,.png,.pdf"
                    required
                    class="tw-form-control tw-file-control"
                >
            </div>

            <button type="submit" class="tw-btn-dark" style="width:100%;margin-top:8px;">
                Kirim Bukti Pembayaran
            </button>
        </form>
        @endif

        <aside class="tw-checkout-card" aria-label="Detail Tagihan dan Rekening Tujuan">
            <h2>Detail Tagihan</h2>

            <div class="tw-summary-list">
                <div class="tw-summary-row">
                    <span>Nomor Pesanan</span>
                    <strong>{{ $order->order_number }}</strong>
                </div>
                @if($order->items && $order->items->isNotEmpty())
                    @foreach($order->items as $item)
                        <div class="tw-summary-row">
                            <span>{{ $item->product_name }} ({{ $item->selected_size_name }}) &times; {{ $item->quantity }}</span>
                            <strong>Rp {{ number_format((float) $item->unit_price * $item->quantity, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="tw-summary-total">
                <span>Total Tagihan</span>
                <span>Rp {{ number_format((float) $order->total, 0, ',', '.') }}</span>
            </div>

            <div class="tw-payment-section-sep">
                <h3>Rekening Tujuan</h3>
                @if($banks->isEmpty())
                    <p style="font-size:0.875rem;color:var(--tw-muted);margin:0;">Belum ada rekening tujuan aktif. Silakan hubungi admin melalui WhatsApp.</p>
                @else
                    <div class="tw-bank-list">
                        @foreach($banks as $bank)
                            <div class="tw-bank-item">
                                <div>
                                    <p class="tw-bank-name">{{ $bank->bank_name }}</p>
                                    <p class="tw-bank-number">{{ $bank->account_number }}</p>
                                    <p class="tw-bank-holder">a.n. {{ $bank->account_name }}</p>
                                </div>
                                <button
                                    type="button"
                                    class="tw-copy-btn"
                                    data-copy-account="{{ $bank->account_number }}"
                                    aria-label="Salin nomor rekening {{ $bank->bank_name }}"
                                >
                                    Salin
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </aside>
    </div>
</main>
@endsection

@push('scripts')
<script>
    (function () {
        document.querySelectorAll('[data-copy-account]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const value = btn.getAttribute('data-copy-account') || '';
                if (!value) return;

                function markCopied() {
                    const original = btn.textContent;
                    btn.textContent = 'Tersalin';
                    setTimeout(function () {
                        btn.textContent = original;
                    }, 1800);
                }

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(value).then(markCopied).catch(function () {});
                } else {
                    const temp = document.createElement('input');
                    temp.value = value;
                    document.body.appendChild(temp);
                    temp.select();
                    try {
                        document.execCommand('copy');
                        markCopied();
                    } finally {
                        document.body.removeChild(temp);
                    }
                }
            });
        });
    })();
</script>
@endpush
