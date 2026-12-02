@extends('layouts.app')

@php
    $displayName = match ($product->slug) {
        'varsity-triwear-26' => 'Jaket MBA',
        'batik-akademia' => 'Batik Angkatan',
        'identity-heavy-tee' => 'Kaos MBA',
        default => $product->name,
    };
    $mainImg = $product->images->first()?->resolved_url ?? match ($product->slug) {
        'varsity-triwear-26' => asset('assets/images/hmp-ugm-work-jacket.png'),
        'batik-akademia' => asset('assets/images/batik-couple.png'),
        default => asset('assets/images/custom-apparel.png'),
    };
@endphp

@section('title', $displayName)

@section('content')
<main class="tw-page-wrap">
    <a href="{{ route('shop') }}" class="tw-back-link">&larr; Kembali ke Koleksi</a>

    <div class="tw-product-layout">
        <div class="tw-gallery-stage tw-reveal">
            <div class="tw-gallery-main">
                <img
                    id="main-product-img"
                    src="{{ $mainImg }}"
                    alt="{{ $displayName }}"
                    width="720"
                    height="780"
                    fetchpriority="high"
                >
            </div>

            @if($product->images->count() > 1)
                <div class="tw-gallery-thumbs" role="group" aria-label="Galeri foto {{ $displayName }}">
                    <button type="button" class="tw-thumb-btn is-active" data-thumb-src="{{ $mainImg }}" aria-label="Tampilkan foto utama">
                        <img src="{{ $mainImg }}" alt="{{ $displayName }}">
                    </button>
                    @foreach($product->images as $img)
                        <button type="button" class="tw-thumb-btn" data-thumb-src="{{ $img->resolved_url }}" aria-label="Tampilkan {{ $img->alt_text ?: 'foto produk' }}">
                            <img src="{{ $img->resolved_url }}" alt="{{ $img->alt_text ?: $displayName }}">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="tw-product-panel tw-reveal-delay">
            <p class="tw-product-panel-cat">{{ $product->category?->name ?? 'Koleksi' }}</p>
            <h1>{{ $displayName }}</h1>
            <p class="tw-product-panel-price">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>

            @if($product->material)
                <p class="tw-product-material"><strong>Bahan:</strong> {{ $product->material }}</p>
            @endif
            <p class="tw-product-desc">{{ $product->description }}</p>

            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                @if($product->sizes->count())
                    <div class="tw-form-group">
                        <label for="size-select" class="tw-form-label">Pilih Ukuran</label>
                        <select id="size-select" class="tw-form-control" required>
                            @foreach($product->sizes as $sz)
                                <option value="{{ $sz->code }}" data-name="{{ $sz->display_name }}">{{ $sz->display_name }}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="size_code" id="size-code" value="{{ $product->sizes->first()->code }}">
                        <input type="hidden" name="size_name" id="size-name" value="{{ $product->sizes->first()->display_name }}">
                    </div>
                @else
                    <input type="hidden" name="size_code" value="ALL">
                    <input type="hidden" name="size_name" value="All Size">
                @endif

                @if($product->variants->count())
                    <div class="tw-form-group">
                        <label for="variant-select" class="tw-form-label">Varian</label>
                        <select id="variant-select" name="variant" class="tw-form-control">
                            @foreach($product->variants as $v)
                                <option value="{{ $v->variant_name }}">{{ $v->variant_name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if($product->motifs->count())
                    <div class="tw-form-group">
                        <label for="motif-select" class="tw-form-label">Motif</label>
                        <select id="motif-select" name="motif" class="tw-form-control">
                            @foreach($product->motifs as $m)
                                <option value="{{ $m->name }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="tw-form-group">
                    <label for="quantity-input" class="tw-form-label">Jumlah</label>
                    <div class="tw-product-submit-row">
                        <div class="tw-qty-stepper">
                            <button type="button" class="tw-qty-step-btn" id="qty-dec" aria-label="Kurangi jumlah">&minus;</button>
                            <input id="quantity-input" type="number" name="quantity" value="1" min="1" max="100" class="tw-qty-step-input">
                            <button type="button" class="tw-qty-step-btn" id="qty-inc" aria-label="Tambah jumlah">+</button>
                        </div>
                        <button type="submit" class="tw-btn-dark tw-product-submit-btn">
                            Tambah ke Keranjang
                        </button>
                    </div>
                </div>
            </form>

            @if($product->sizeCharts->count())
                <div class="tw-size-chart-wrap">
                    <h2>Panduan Ukuran (cm)</h2>
                    <table class="tw-size-table">
                        <thead>
                            <tr>
                                <th>Ukuran</th>
                                <th>Panjang</th>
                                <th>Lebar</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($product->sizeCharts as $row)
                                <tr>
                                    <td><strong>{{ $row->label }}</strong></td>
                                    <td>{{ $row->length_cm ?? '-' }}</td>
                                    <td>{{ $row->width_cm ?? '-' }}</td>
                                    <td style="color:var(--tw-muted);">{{ $row->notes }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    (function () {
        const sel = document.getElementById('size-select');
        if (sel) {
            sel.addEventListener('change', function () {
                const opt = sel.options[sel.selectedIndex];
                document.getElementById('size-code').value = opt.value;
                document.getElementById('size-name').value = opt.dataset.name;
            });
        }

        const mainImg = document.getElementById('main-product-img');
        const thumbBtns = Array.from(document.querySelectorAll('[data-thumb-src]'));
        thumbBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (mainImg) mainImg.src = btn.dataset.thumbSrc;
                thumbBtns.forEach(function (b) { b.classList.remove('is-active'); });
                btn.classList.add('is-active');
            });
        });

        const qtyInput = document.getElementById('quantity-input');
        const qtyDec = document.getElementById('qty-dec');
        const qtyInc = document.getElementById('qty-inc');
        if (qtyInput && qtyDec && qtyInc) {
            function setQty(val) {
                const parsed = parseInt(val, 10);
                qtyInput.value = Number.isNaN(parsed) ? 1 : Math.max(1, Math.min(100, parsed));
            }
            qtyDec.addEventListener('click', function () {
                setQty((parseInt(qtyInput.value, 10) || 1) - 1);
            });
            qtyInc.addEventListener('click', function () {
                setQty((parseInt(qtyInput.value, 10) || 1) + 1);
            });
            qtyInput.addEventListener('change', function () {
                setQty(qtyInput.value);
            });
        }
    })();
</script>
@endpush
