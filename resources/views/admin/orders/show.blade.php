@extends('admin.layouts.app')

@section('title', 'Pesanan ' . $order->order_number)

@section('content')
<div class="adm-page-head">
    <div>
        <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn--outline adm-btn--sm" style="margin-bottom:10px;">
            <x-admin-icon name="arrow-left" />
            <span>Kembali ke Pesanan</span>
        </a>
        <h2>Pesanan {{ $order->order_number }}</h2>
        <p>Dibuat {{ $order->created_at?->format('d M Y H:i') }} &middot; Kategori {{ ucfirst($order->category_key) }}</p>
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
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <h3>Riwayat Bukti Pembayaran</h3>
            </div>

            @if($order->payments->isEmpty())
                <div class="adm-empty">Pembeli belum mengunggah bukti transfer.</div>
            @else
                <div class="adm-table-scroll">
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
            @endif
        </section>
    </div>

    <div class="adm-col-stack">
        <section class="adm-card">
            <div class="adm-card-head">
                <h3>Data Pembeli</h3>
                @if($order->customer?->whatsapp)
                    @php
                        $waDigits = preg_replace('/[^0-9]/', '', (string) $order->customer->whatsapp);
                        if (str_starts_with($waDigits, '0')) {
                            $waDigits = '62' . substr($waDigits, 1);
                        }
                    @endphp
                    <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="adm-btn adm-btn--outline adm-btn--sm">
                        <x-admin-icon name="chat" />
                        <span>Chat WhatsApp</span>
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
                <div class="adm-kv-row">
                    <span>Alamat</span>
                    <strong>{{ $order->customer?->address ?? '-' }}</strong>
                </div>
                <div class="adm-kv-row">
                    <span>Tautan Pembayaran</span>
                    <strong>
                        <a href="{{ route('payment.proof', $order->order_number) }}" target="_blank" rel="noopener" class="adm-link--accent">Buka Halaman Pembeli</a>
                    </strong>
                </div>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <h3>Perbarui Status Pesanan</h3>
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
                        <label for="customer_note" class="adm-label">Catatan Pembeli / Internal</label>
                        <textarea id="customer_note" name="customer_note" class="adm-textarea" rows="3">{{ old('customer_note', $order->customer_note) }}</textarea>
                    </div>
                </div>

                <div class="adm-form-actions">
                    <button type="submit" class="adm-btn adm-btn--block">
                        <x-admin-icon name="save" />
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection
