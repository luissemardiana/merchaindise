@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
@php
    $selectedUniversity = old('university', \App\Models\Order::DEFAULT_UNIVERSITY);
    $selectedFaculty = old('faculty', \App\Models\Order::DEFAULT_FACULTY);
    $selectedShipping = old('shipping_option', \App\Models\Order::SHIPPING_PICKUP_MM_UGM);
    $isUniversityOther = $selectedUniversity === '__other__';
    $isFacultyOther = $selectedFaculty === '__other__';
    $isDelivery = $selectedShipping === \App\Models\Order::SHIPPING_DELIVERY;
@endphp

<main class="tw-page-wrap">
    <a href="{{ route('cart') }}" class="tw-back-link">&larr; Kembali ke Keranjang</a>

    <section class="tw-page-banner tw-reveal" aria-labelledby="checkout-title">
        <h1 id="checkout-title">Checkout <span class="tw-accent-text">Pesanan</span></h1>
        <p>Lengkapi data pembeli dan opsi pengiriman. Rincian pesanan akan otomatis tercatat dan diteruskan ke WhatsApp Admin untuk proses pembayaran.</p>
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
        <form action="{{ route('checkout.process') }}" method="POST" class="tw-checkout-card" id="checkout-form">
            @csrf
            <h2>Data Pembeli &amp; Pengiriman</h2>

            <div class="tw-form-group">
                <label for="full_name" class="tw-form-label">Nama Lengkap</label>
                <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" placeholder="Nama lengkap penerima" required class="tw-form-control">
            </div>

            <div class="tw-form-group">
                <label for="whatsapp" class="tw-form-label">No. WhatsApp</label>
                <input id="whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp') }}" placeholder="08xxxxxxxxxx" required class="tw-form-control">
            </div>

            <div class="tw-form-group">
                <label for="university" class="tw-form-label">Universitas</label>
                <select id="university" name="university" required class="tw-form-control">
                    <option value="{{ \App\Models\Order::DEFAULT_UNIVERSITY }}" @selected($selectedUniversity === \App\Models\Order::DEFAULT_UNIVERSITY)>
                        {{ \App\Models\Order::DEFAULT_UNIVERSITY }}
                    </option>
                    <option value="__other__" @selected($isUniversityOther)>Lainnya (isi manual)</option>
                </select>
            </div>

            <div class="tw-form-group" id="university-other-wrap" @if(!$isUniversityOther) hidden @endif>
                <label for="university_other" class="tw-form-label">Nama Universitas</label>
                <input
                    id="university_other"
                    type="text"
                    name="university_other"
                    value="{{ old('university_other') }}"
                    placeholder="Tulis nama universitas"
                    class="tw-form-control"
                    @if($isUniversityOther) required @endif
                >
            </div>

            <div class="tw-form-group">
                <label for="faculty" class="tw-form-label">Fakultas</label>
                <select id="faculty" name="faculty" required class="tw-form-control">
                    <option value="{{ \App\Models\Order::DEFAULT_FACULTY }}" @selected($selectedFaculty === \App\Models\Order::DEFAULT_FACULTY)>
                        {{ \App\Models\Order::DEFAULT_FACULTY }}
                    </option>
                    <option value="__other__" @selected($isFacultyOther)>Lainnya (isi manual)</option>
                </select>
            </div>

            <div class="tw-form-group" id="faculty-other-wrap" @if(!$isFacultyOther) hidden @endif>
                <label for="faculty_other" class="tw-form-label">Nama Fakultas</label>
                <input
                    id="faculty_other"
                    type="text"
                    name="faculty_other"
                    value="{{ old('faculty_other') }}"
                    placeholder="Tulis nama fakultas"
                    class="tw-form-control"
                    @if($isFacultyOther) required @endif
                >
            </div>

            <div class="tw-form-group">
                <label for="study_program" class="tw-form-label">Program Studi</label>
                <input
                    id="study_program"
                    type="text"
                    name="study_program"
                    value="{{ old('study_program') }}"
                    placeholder="Contoh: MBA 86"
                    required
                    class="tw-form-control"
                >
            </div>

            <fieldset class="tw-radio-fieldset tw-form-group">
                <legend class="tw-form-label">Opsi Pengiriman</legend>
                <div class="tw-radio-grid">
                    <label class="tw-radio-card">
                        <input
                            type="radio"
                            name="shipping_option"
                            value="{{ \App\Models\Order::SHIPPING_PICKUP_MM_UGM }}"
                            @checked(!$isDelivery)
                        >
                        <span class="tw-radio-copy">
                            <strong>Diambil sendiri di MM UGM</strong>
                            <span>Pengambilan langsung di kampus MM UGM (tanpa ongkir).</span>
                        </span>
                    </label>

                    <label class="tw-radio-card">
                        <input
                            type="radio"
                            name="shipping_option"
                            value="{{ \App\Models\Order::SHIPPING_DELIVERY }}"
                            @checked($isDelivery)
                        >
                        <span class="tw-radio-copy">
                            <strong>Dikirim ke alamat rumah / kantor</strong>
                            <span>Ongkos kirim dikonfirmasi admin via WhatsApp sesuai alamat.</span>
                        </span>
                    </label>
                </div>
            </fieldset>

            <div class="tw-form-group" id="address-wrap" @if(!$isDelivery) hidden @endif>
                <label for="address" class="tw-form-label">Alamat Pengiriman Lengkap</label>
                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    placeholder="Nama jalan, nomor rumah/kantor, kecamatan, kota, kode pos"
                    class="tw-form-control"
                    @if($isDelivery) required @endif
                >{{ old('address') }}</textarea>
                <p class="tw-shipping-note">
                    Ongkos kirim belum termasuk dalam total produk dan akan dikonfirmasi oleh admin melalui WhatsApp.
                </p>
            </div>

            <div class="tw-form-group">
                <label for="customer_note" class="tw-form-label">Catatan (Opsional)</label>
                <textarea id="customer_note" name="customer_note" rows="2" placeholder="Catatan ukuran, cutting, atau pengiriman" class="tw-form-control">{{ old('customer_note') }}</textarea>
            </div>

            <button type="submit" class="tw-btn-dark" style="width:100%;margin-top:8px;">
                Kirim Pesanan ke WhatsApp
            </button>
            <p class="tw-field-hint">
                Setelah klik tombol di atas, kamu akan diarahkan ke WhatsApp Admin dengan rincian pesanan lengkap untuk konfirmasi dan pembayaran.
            </p>
        </form>

        <aside class="tw-checkout-card" aria-label="Ringkasan Pesanan">
            <h2>Ringkasan Pesanan</h2>
            <div class="tw-summary-list">
                @foreach($cart as $item)
                    @php
                        $thumb = !empty($item['image']) ? $item['image'] : match ($item['slug'] ?? '') {
                            'varsity-triwear-26' => asset('assets/images/jaket-mba-overview.png'),
                            'batik-akademia' => asset('assets/images/batik-couple.png'),
                            'identity-heavy-tee' => asset('assets/images/kaos-mba-studio.jpg'),
                            'baju-korsa' => asset('assets/images/baju-korsa-overview.jpg'),
                            default => asset('assets/images/custom-apparel.png'),
                        };
                    @endphp
                    <div class="tw-summary-item">
                        <div class="tw-summary-item-left">
                            <img
                                src="{{ $thumb }}"
                                alt="{{ $item['name'] }}"
                                class="tw-summary-thumb"
                                width="56"
                                height="56"
                                loading="lazy"
                            >
                            <div class="tw-summary-item-copy">
                                <span class="tw-summary-item-name">{{ $item['name'] }}</span>
                                <span class="tw-summary-item-meta">
                                    Ukuran {{ $item['size_name'] }}
                                    @if(!empty($item['variant'])) &middot; {{ $item['variant'] }} @endif
                                    @if(!empty($item['motif'])) &middot; {{ $item['motif'] }} @endif
                                    &middot; &times;{{ $item['quantity'] }}
                                </span>
                            </div>
                        </div>
                        <strong class="tw-summary-item-price">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</strong>
                    </div>
                @endforeach
                <div class="tw-summary-row" style="padding-top:12px;border-top:1px solid #efede7;">
                    <span>Subtotal Produk</span>
                    <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
                <div class="tw-summary-row">
                    <span>Ongkos Kirim</span>
                    <strong id="summary-shipping-value">
                        {{ $isDelivery ? 'Dikonfirmasi via WhatsApp' : 'Rp 0 (MM UGM)' }}
                    </strong>
                </div>
            </div>
            <div class="tw-summary-total">
                <span id="summary-total-label">{{ $isDelivery ? 'Total Sementara' : 'Total' }}</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </aside>
    </div>
</main>
@endsection

@push('scripts')
<script>
    (function () {
        const universitySelect = document.getElementById('university');
        const universityOtherWrap = document.getElementById('university-other-wrap');
        const universityOtherInput = document.getElementById('university_other');

        const facultySelect = document.getElementById('faculty');
        const facultyOtherWrap = document.getElementById('faculty-other-wrap');
        const facultyOtherInput = document.getElementById('faculty_other');

        const shippingRadios = Array.from(document.querySelectorAll('input[name="shipping_option"]'));
        const addressWrap = document.getElementById('address-wrap');
        const addressInput = document.getElementById('address');
        const shippingValueEl = document.getElementById('summary-shipping-value');
        const totalLabelEl = document.getElementById('summary-total-label');

        function syncOtherInput(selectEl, wrapEl, inputEl) {
            if (!selectEl || !wrapEl || !inputEl) return;
            const isOther = selectEl.value === '__other__';
            wrapEl.hidden = !isOther;
            inputEl.required = isOther;
            if (!isOther) {
                inputEl.value = '';
            }
        }

        function syncShipping() {
            const selected = shippingRadios.find(function (r) { return r.checked; });
            const isDelivery = selected && selected.value === 'delivery';
            if (addressWrap) addressWrap.hidden = !isDelivery;
            if (addressInput) addressInput.required = isDelivery;
            if (shippingValueEl) {
                shippingValueEl.textContent = isDelivery ? 'Dikonfirmasi via WhatsApp' : 'Rp 0 (MM UGM)';
            }
            if (totalLabelEl) {
                totalLabelEl.textContent = isDelivery ? 'Total Sementara' : 'Total';
            }
        }

        if (universitySelect) {
            universitySelect.addEventListener('change', function () {
                syncOtherInput(universitySelect, universityOtherWrap, universityOtherInput);
            });
        }
        if (facultySelect) {
            facultySelect.addEventListener('change', function () {
                syncOtherInput(facultySelect, facultyOtherWrap, facultyOtherInput);
            });
        }
        shippingRadios.forEach(function (radio) {
            radio.addEventListener('change', syncShipping);
        });

        syncShipping();
    })();
</script>
@endpush
