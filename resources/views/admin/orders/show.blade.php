@extends('admin.layouts.app')

@section('title', 'Pesanan ' . $order->order_number)

@section('content')
@php
    $itemsSubtotal = $order->itemsSubtotal();
    $shippingCost = (float) $order->shipping_cost;
    $adminFee = (float) $order->admin_fee;
    $isDelivery = $order->shipping_option === \App\Models\Order::SHIPPING_DELIVERY;

    $waCustomerUrl = null;
    if ($order->customer?->whatsapp) {
        $waDigits = preg_replace('/[^0-9]/', '', (string) $order->customer->whatsapp);
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '62' . substr($waDigits, 1);
        }
        $fmt = fn (float $amount): string => 'Rp ' . number_format($amount, 0, ',', '.');
        $sep = '──────────────────────';
        $replyLines = [
            'Halo *' . ($order->customer->full_name ?: 'Kak') . '*, berikut rekap tagihan pesanan *MBAUNIFORM* kamu:',
            '',
            "*NO. PESANAN: {$order->order_number}*",
            $sep,
            '',
            '*DETAIL PESANAN*',
            '- Pengiriman: ' . $order->shippingOptionLabel(),
            '',
            '*RINCIAN BIAYA*',
            '- Subtotal Produk: ' . $fmt($itemsSubtotal),
            '- Ongkos Kirim: ' . $fmt($shippingCost),
        ];
        if ($adminFee > 0) {
            $replyLines[] = '- Biaya Admin: ' . $fmt($adminFee);
        }
        $replyLines[] = '- *Total Akhir: ' . $fmt((float) $order->total) . '*';
        if ($banks->isNotEmpty()) {
            $replyLines[] = '';
            $replyLines[] = '*REKENING PEMBAYARAN*';
            foreach ($banks as $bank) {
                $replyLines[] = "- *{$bank->bank_name}*: *{$bank->account_number}* (a.n. {$bank->account_name})";
            }
        }
        $replyLines[] = $sep;
        $replyLines[] = '';
        $replyLines[] = 'Silakan kirim bukti transfer di chat ini setelah pembayaran ya. Terima kasih!';
        $waCustomerUrl = 'https://wa.me/' . $waDigits . '?text=' . rawurlencode(implode("\n", $replyLines));
    }
@endphp

<div class="adm-page-head">
    <div>
        <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn--outline adm-btn--sm" style="margin-bottom:10px;">
            <x-admin-icon name="arrow-left" />
            <span>Kembali ke Pesanan</span>
        </a>
        <h2>Pesanan {{ $order->order_number }}</h2>
        <p>Dibuat {{ $order->created_at?->format('d M Y H:i') }} &middot; Kategori {{ ucfirst($order->category_key) }} &middot; {{ $order->shippingOptionLabel() }}</p>
    </div>
    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" data-confirm="Hapus permanen pesanan {{ $order->order_number }}? Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus Pesanan" data-confirm-cta="Ya, Hapus" data-confirm-tone="danger">
        @csrf
        @method('DELETE')
        <button type="submit" class="adm-btn adm-btn--danger">
            <x-admin-icon name="trash" />
            <span>Hapus Pesanan</span>
        </button>
    </form>
</div>

<div class="adm-split">
    <div class="adm-col-stack">
        <section class="adm-card">
            <div class="adm-card-head">
                <h3>Item Pesanan</h3>
                <strong class="adm-num">Rp {{ number_format((float) $order->total, 0, ',', '.') }}</strong>
            </div>

            <div class="adm-table-scroll">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Ukuran / Varian</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->product_name }}</strong>
                                    <div class="adm-muted">{{ $item->category_name }}</div>
                                </td>
                                <td>
                                    {{ $item->selected_size_name }}
                                    @if($item->selected_variant) &middot; {{ $item->selected_variant }} @endif
                                    @if($item->selected_motif) &middot; {{ $item->selected_motif }} @endif
                                </td>
                                <td class="adm-num">{{ $item->quantity }}</td>
                                <td class="adm-num"><strong>Rp {{ number_format((float) $item->unit_price * $item->quantity, 0, ',', '.') }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="adm-kv" style="margin-top:16px;padding-top:14px;border-top:1px solid var(--adm-border);">
                <div class="adm-kv-row">
                    <span>Subtotal Produk</span>
                    <strong class="adm-num">Rp {{ number_format($itemsSubtotal, 0, ',', '.') }}</strong>
                </div>
                <div class="adm-kv-row">
                    <span>Ongkos Kirim</span>
                    <strong class="adm-num">
                        @if($isDelivery && $shippingCost <= 0)
                            <span class="adm-badge adm-badge--warn">Belum diisi</span>
                        @else
                            Rp {{ number_format($shippingCost, 0, ',', '.') }}
                        @endif
                    </strong>
                </div>
                <div class="adm-kv-row">
                    <span>Biaya Admin</span>
                    <strong class="adm-num">Rp {{ number_format($adminFee, 0, ',', '.') }}</strong>
                </div>
                <div class="adm-kv-row" style="padding-top:8px;border-top:1px dashed var(--adm-border);">
                    <span><strong>Total Akhir</strong></span>
                    <strong class="adm-num" style="font-size:1.05rem;">Rp {{ number_format((float) $order->total, 0, ',', '.') }}</strong>
                </div>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <h3>Bukti Pembayaran</h3>
            </div>

            @if($order->payments->isEmpty())
                <div class="adm-empty" style="padding:18px 14px;">Belum ada bukti pembayaran yang diunggah untuk pesanan ini.</div>
            @else
                <div class="adm-table-scroll" style="margin-bottom:16px;">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>Bank</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Dikirim</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->payments as $payment)
                                @php
                                    $pBadge = match ($payment->status) {
                                        'approved' => ['Disetujui', 'adm-badge--success'],
                                        'waiting_verification' => ['Menunggu Verifikasi', 'adm-badge--warn'],
                                        'rejected' => ['Ditolak', 'adm-badge--danger'],
                                        default => [$payment->status, ''],
                                    };
                                @endphp
                                <tr>
                                    <td>{{ $payment->bankAccount?->bank_name ?? '-' }}</td>
                                    <td class="adm-num"><strong>Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</strong></td>
                                    <td><span class="adm-badge {{ $pBadge[1] }}">{{ $pBadge[0] }}</span></td>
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
            @endif

            <form action="{{ route('admin.payments.store') }}" method="POST" enctype="multipart/form-data" class="adm-form-stack" style="padding-top:16px;border-top:1px solid var(--adm-border);">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">

                <div class="adm-form-grid adm-form-grid--2">
                    <div class="adm-field">
                        <label for="pay-bank" class="adm-label">Rekening Tujuan</label>
                        <select id="pay-bank" name="bank_account_id" class="adm-select">
                            <option value="">-- Pilih Rekening (Opsional) --</option>
                            @foreach($banks as $bank)
                                <option value="{{ $bank->id }}" @selected((string) old('bank_account_id') === (string) $bank->id)>
                                    {{ $bank->bank_name }} - {{ $bank->account_number }} (a.n. {{ $bank->account_name }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="adm-field">
                        <label for="pay-amount" class="adm-label">Nominal Transfer (Rp)</label>
                        <input id="pay-amount" type="number" name="amount" value="{{ old('amount', (int) $order->total) }}" min="1" step="1000" required class="adm-input">
                    </div>

                    <div class="adm-field">
                        <label for="pay-status" class="adm-label">Status Pembayaran</label>
                        @php $uploadStatus = old('status', 'approved'); @endphp
                        <select id="pay-status" name="status" class="adm-select" required>
                            <option value="approved" @selected($uploadStatus === 'approved')>Disetujui (Lunas &amp; Diproses)</option>
                            <option value="waiting_verification" @selected($uploadStatus === 'waiting_verification')>Menunggu Verifikasi</option>
                            <option value="rejected" @selected($uploadStatus === 'rejected')>Ditolak</option>
                        </select>
                    </div>

                    <div class="adm-field">
                        <label for="pay-proof" class="adm-label">File Bukti Bayar (JPG, PNG, WEBP, PDF &middot; Maks. 5MB)</label>
                        <input id="pay-proof" type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf" required class="adm-input adm-file">
                    </div>
                </div>

                <div class="adm-form-actions">
                    <button type="submit" class="adm-btn">
                        <x-admin-icon name="plus" />
                        <span>Upload Bukti Pembayaran</span>
                    </button>
                </div>
            </form>
        </section>
    </div>

    <div class="adm-col-stack">
        <section class="adm-card">
            <div class="adm-card-head">
                <h3>Data Pembeli &amp; Pengiriman</h3>
                @if($waCustomerUrl)
                    <a href="{{ $waCustomerUrl }}" target="_blank" rel="noopener" class="adm-btn adm-btn--outline adm-btn--sm">
                        <x-admin-icon name="chat" />
                        <span>Kirim Tagihan WA</span>
                    </a>
                @endif
            </div>

            <div class="adm-kv">
                <div class="adm-kv-row">
                    <span>Nama</span>
                    <strong>{{ $order->customer?->full_name ?? '-' }}</strong>
                </div>
                <div class="adm-kv-row">
                    <span>WhatsApp</span>
                    <strong>{{ $order->customer?->whatsapp ?? '-' }}</strong>
                </div>
                @if($order->customer?->university)
                    <div class="adm-kv-row">
                        <span>Universitas</span>
                        <strong>{{ $order->customer->university }}</strong>
                    </div>
                @endif
                @if($order->customer?->faculty)
                    <div class="adm-kv-row">
                        <span>Fakultas</span>
                        <strong>{{ $order->customer->faculty }}</strong>
                    </div>
                @endif
                @if($order->customer?->study_program)
                    <div class="adm-kv-row">
                        <span>Program Studi</span>
                        <strong>{{ $order->customer->study_program }}</strong>
                    </div>
                @endif
                <div class="adm-kv-row">
                    <span>Opsi Pengiriman</span>
                    <strong>{{ $order->shippingOptionLabel() }}</strong>
                </div>
                <div class="adm-kv-row">
                    <span>Alamat</span>
                    <strong>{{ $order->customer?->address ?? '-' }}</strong>
                </div>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <h3>Rekap Biaya &amp; Status Pesanan</h3>
            </div>

            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="adm-form-stack">
                @csrf
                @method('PUT')

                <div class="adm-form-grid adm-form-grid--2">
                    <div class="adm-field">
                        <label for="payment_status" class="adm-label">Status Pembayaran</label>
                        <select id="payment_status" name="payment_status" class="adm-select" required>
                            <option value="waiting_payment" @selected(old('payment_status', $order->payment_status) === 'waiting_payment')>Menunggu Pembayaran</option>
                            <option value="waiting_verification" @selected(old('payment_status', $order->payment_status) === 'waiting_verification')>Menunggu Verifikasi</option>
                            <option value="approved" @selected(old('payment_status', $order->payment_status) === 'approved')>Disetujui</option>
                            <option value="rejected" @selected(old('payment_status', $order->payment_status) === 'rejected')>Ditolak</option>
                        </select>
                    </div>

                    <div class="adm-field">
                        <label for="production_status" class="adm-label">Status Produksi</label>
                        <select id="production_status" name="production_status" class="adm-select" required>
                            <option value="created" @selected(old('production_status', $order->production_status) === 'created')>Dibuat</option>
                            <option value="processing" @selected(old('production_status', $order->production_status) === 'processing')>Diproses</option>
                            <option value="completed" @selected(old('production_status', $order->production_status) === 'completed')>Selesai</option>
                        </select>
                    </div>

                    <div class="adm-field adm-col-full">
                        <label for="shipping_option" class="adm-label">Opsi Pengiriman</label>
                        @php $currentShipping = old('shipping_option', $order->shipping_option ?: \App\Models\Order::SHIPPING_PICKUP_MM_UGM); @endphp
                        <select id="shipping_option" name="shipping_option" class="adm-select">
                            <option value="{{ \App\Models\Order::SHIPPING_PICKUP_MM_UGM }}" @selected($currentShipping === \App\Models\Order::SHIPPING_PICKUP_MM_UGM)>Diambil sendiri di MM UGM</option>
                            <option value="{{ \App\Models\Order::SHIPPING_DELIVERY }}" @selected($currentShipping === \App\Models\Order::SHIPPING_DELIVERY)>Dikirim ke alamat rumah / kantor</option>
                        </select>
                    </div>

                    <div class="adm-field">
                        <label for="shipping_cost" class="adm-label">Ongkos Kirim (Rp)</label>
                        <input
                            id="shipping_cost"
                            type="number"
                            name="shipping_cost"
                            value="{{ old('shipping_cost', (int) $order->shipping_cost) }}"
                            min="0"
                            step="1000"
                            class="adm-input"
                            data-fee-input
                        >
                    </div>

                    <div class="adm-field">
                        <label for="admin_fee" class="adm-label">Biaya Admin (Rp)</label>
                        <input
                            id="admin_fee"
                            type="number"
                            name="admin_fee"
                            value="{{ old('admin_fee', (int) $order->admin_fee) }}"
                            min="0"
                            step="500"
                            class="adm-input"
                            data-fee-input
                        >
                    </div>

                    <div class="adm-field adm-col-full">
                        <div class="adm-kv-row" style="padding:10px 12px;border-radius:10px;background:var(--adm-bg);border:1px solid var(--adm-border);">
                            <span>Estimasi Total Akhir (Subtotal + Ongkir + Admin)</span>
                            <strong id="live-grand-total" class="adm-num">Rp {{ number_format((float) $order->total, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="adm-field adm-col-full">
                        <label for="shipping_address" class="adm-label">Alamat Pengiriman</label>
                        <textarea id="shipping_address" name="shipping_address" class="adm-textarea" rows="2">{{ old('shipping_address', $order->customer?->address) }}</textarea>
                    </div>

                    <div class="adm-field adm-col-full">
                        <label for="customer_note" class="adm-label">Catatan Pembeli / Internal</label>
                        <textarea id="customer_note" name="customer_note" class="adm-textarea" rows="3">{{ old('customer_note', $order->customer_note) }}</textarea>
                    </div>
                </div>

                <div class="adm-form-actions">
                    <button type="submit" class="adm-btn adm-btn--block">
                        <x-admin-icon name="save" />
                        <span>Simpan Rekap &amp; Status</span>
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const subtotal = {{ (float) $itemsSubtotal }};
        const shippingInput = document.getElementById('shipping_cost');
        const adminFeeInput = document.getElementById('admin_fee');
        const totalEl = document.getElementById('live-grand-total');
        if (!shippingInput || !adminFeeInput || !totalEl) return;

        function updateTotal() {
            const ship = Math.max(0, parseFloat(shippingInput.value) || 0);
            const fee = Math.max(0, parseFloat(adminFeeInput.value) || 0);
            const sum = Math.round(subtotal + ship + fee);
            totalEl.textContent = 'Rp ' + sum.toLocaleString('id-ID');
        }

        shippingInput.addEventListener('input', updateTotal);
        adminFeeInput.addEventListener('input', updateTotal);
    })();
</script>
@endpush
