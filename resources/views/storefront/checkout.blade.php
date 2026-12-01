@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<main class="tw-page-wrap">
    <a href="{{ route('cart') }}" class="tw-back-link">&larr; Kembali ke Keranjang</a>

    <section class="tw-page-banner tw-reveal" aria-labelledby="checkout-title">
        <h1 id="checkout-title">Checkout Pesanan</h1>
        <p>Lengkapi data pengiriman dan kontak WhatsApp agar tim kami bisa memproses pesananmu.</p>
    </section>

    @if($errors->any())
        <div role="alert" style="background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;padding:14px 18px;border-radius:14px;margin-bottom:20px;font-size:0.9rem;">
            <strong>Periksa kembali data kamu:</strong>
            <ul style="margin:6px 0 0 18px;padding:0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="tw-checkout-grid">
        <form action="{{ route('checkout.process') }}" method="POST" class="tw-checkout-card">
            @csrf
            <h2>Data Pembeli &amp; Pengiriman</h2>

            <div class="tw-form-group">
                <label for="full_name" class="tw-form-label">Nama Lengkap</label>
                <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" placeholder="Your Name" required class="tw-form-control">
            </div>

            <div class="tw-form-group">
                <label for="email" class="tw-form-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="email@example.com" required class="tw-form-control">
            </div>

            <div class="tw-form-group">
                <label for="whatsapp" class="tw-form-label">No. WhatsApp</label>
                <input id="whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp') }}" placeholder="08xxxxxxxxxx" required class="tw-form-control">
            </div>

            <div class="tw-form-group">
                <label for="address" class="tw-form-label">Alamat Lengkap</label>
                <textarea id="address" name="address" rows="3" placeholder="Nama jalan, nomor rumah, kecamatan, kota, kode pos" required class="tw-form-control">{{ old('address') }}</textarea>
            </div>

            <div class="tw-form-group">
                <label for="customer_note" class="tw-form-label">Catatan (Opsional)</label>
                <textarea id="customer_note" name="customer_note" rows="2" placeholder="Catatan ukuran, cutting, atau pengiriman" class="tw-form-control">{{ old('customer_note') }}</textarea>
            </div>

            <button type="submit" class="tw-btn-dark" style="width:100%;margin-top:8px;">
                Buat Pesanan
            </button>
        </form>

        <aside class="tw-checkout-card" aria-label="Ringkasan Pesanan">
            <h2>Ringkasan Pesanan</h2>
            <div class="tw-summary-list">
                @foreach($cart as $item)
                    <div class="tw-summary-row">
                        <span>
                            {{ $item['name'] }} ({{ $item['size_name'] }})
                            @if(!empty($item['variant'])) &middot; {{ $item['variant'] }} @endif
                            @if(!empty($item['motif'])) &middot; {{ $item['motif'] }} @endif
                            &times; {{ $item['quantity'] }}
                        </span>
                        <strong>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</strong>
                    </div>
                @endforeach
            </div>
            <div class="tw-summary-total">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </aside>
    </div>
</main>
@endsection
