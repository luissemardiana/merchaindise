@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<main class="tw-page-wrap">
    <section class="tw-page-banner tw-reveal" aria-labelledby="cart-title">
        <h1 id="cart-title">Keranjang Belanja</h1>
        <p>Periksa kembali ukuran, varian, dan jumlah pesananmu sebelum checkout.</p>
    </section>

    @if(empty($cart))
        <div class="tw-empty-state" style="background:#ffffff;border:1px solid var(--tw-border);border-radius:20px;">
            <p>Keranjangmu masih kosong.</p>
            <a href="{{ route('shop') }}" class="tw-btn-dark">Lihat Koleksi</a>
        </div>
    @else
        <form action="{{ route('cart.update') }}" method="POST" class="tw-cart-card">
            @csrf
            <div class="tw-cart-list">
                @foreach($cart as $key => $item)
                    @php
                        $thumb = $item['image'] ?: match ($item['slug'] ?? '') {
                            'varsity-triwear-26' => asset('assets/images/hmp-ugm-work-jacket.png'),
                            'batik-akademia' => asset('assets/images/batik-couple.png'),
                            default => asset('assets/images/custom-apparel.png'),
                        };
                    @endphp
                    <div class="tw-cart-item">
                        <div class="tw-cart-item-info">
                            <img src="{{ $thumb }}" alt="{{ $item['name'] }}" class="tw-cart-thumb" width="72" height="84">
                            <div>
                                <h2>{{ $item['name'] }}</h2>
                                <p class="tw-cart-item-meta">
                                    Ukuran: {{ $item['size_name'] }}
                                    @if(!empty($item['variant'])) &middot; {{ $item['variant'] }} @endif
                                    @if(!empty($item['motif'])) &middot; {{ $item['motif'] }} @endif
                                </p>
                                <p class="tw-cart-item-price">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <div class="tw-cart-item-actions">
                            <label for="qty-{{ $key }}" class="sr-only">Jumlah {{ $item['name'] }}</label>
                            <div class="tw-qty-stepper" data-qty-stepper>
                                <button type="button" class="tw-qty-step-btn" data-qty-dec aria-label="Kurangi jumlah {{ $item['name'] }}">&minus;</button>
                                <input
                                    id="qty-{{ $key }}"
                                    type="number"
                                    name="quantities[{{ $key }}]"
                                    value="{{ $item['quantity'] }}"
                                    min="0"
                                    max="100"
                                    class="tw-qty-step-input"
                                    data-qty-input
                                >
                                <button type="button" class="tw-qty-step-btn" data-qty-inc aria-label="Tambah jumlah {{ $item['name'] }}">+</button>
                            </div>
                            <button type="submit" formaction="{{ route('cart.remove', $key) }}" class="tw-remove-btn">
                                Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="tw-cart-footer">
                <div class="tw-cart-total">
                    Total: <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
                <div class="tw-cart-btns">
                    <button type="submit" class="tw-btn-outline">Update Keranjang</button>
                    <a href="{{ route('checkout') }}" class="tw-btn-dark">Checkout</a>
                </div>
            </div>
        </form>
    @endif
</main>
@endsection

@push('scripts')
<script>
    (function () {
        document.querySelectorAll('[data-qty-stepper]').forEach(function (stepper) {
            const input = stepper.querySelector('[data-qty-input]');
            const dec = stepper.querySelector('[data-qty-dec]');
            const inc = stepper.querySelector('[data-qty-inc]');
            if (!input || !dec || !inc) return;

            const min = parseInt(input.min || '0', 10);
            const max = parseInt(input.max || '100', 10);

            function setQty(val) {
                const parsed = parseInt(val, 10);
                input.value = Number.isNaN(parsed) ? min : Math.max(min, Math.min(max, parsed));
            }

            dec.addEventListener('click', function () {
                setQty((parseInt(input.value, 10) || 0) - 1);
            });

            inc.addEventListener('click', function () {
                setQty((parseInt(input.value, 10) || 0) + 1);
            });

            input.addEventListener('change', function () {
                setQty(input.value);
            });
        });
    })();
</script>
@endpush
