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

        <div class="tw-product-right-stack tw-reveal-delay">
            @php
                $descBlocks = $product->description
                    ? array_values(array_filter(preg_split("/\r?\n\r?\n/", trim((string) $product->description)) ?: []))
                    : [];
                $leadDesc = $descBlocks[0] ?? null;
                $detailBlocks = array_slice($descBlocks, 1);
                $leadIsSingleLineCare = $leadDesc && str_starts_with(trim($leadDesc), 'Perawatan:');
            @endphp

            <section class="tw-product-panel" aria-label="Informasi pembelian produk">
                <p class="tw-product-panel-cat">{{ $product->category?->name ?? 'Koleksi' }}</p>
                <h1>{{ $displayName }}</h1>
                <p class="tw-product-panel-price">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>

                @if($product->material)
                    <div class="tw-product-material">
                        <span class="tw-material-label">Bahan Utama</span>
                        <strong>{{ $product->material }}</strong>
                    </div>
                @endif

                @if($leadDesc && !$leadIsSingleLineCare)
                    <p class="tw-product-lead">{{ $leadDesc }}</p>
                @endif

                <form action="{{ route('cart.add') }}" method="POST" class="tw-product-form">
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

                    <div class="tw-form-group" style="margin-bottom:0;">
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
            </section>

            @if(!empty($detailBlocks))
                <section class="tw-product-info-card" aria-labelledby="spec-card-title">
                    <h2 id="spec-card-title" class="tw-info-card-title">Detail &amp; Spesifikasi</h2>
                    <div class="tw-product-desc-rich">
                        @foreach($detailBlocks as $block)
                            @php
                                $lines = array_values(array_filter(array_map('trim', preg_split("/\r?\n/", $block) ?: [])));
                                $bulletLines = array_values(array_filter($lines, fn ($l) => str_starts_with($l, '- ')));
                                $textLines = array_values(array_filter($lines, fn ($l) => ! str_starts_with($l, '- ')));
                            @endphp
                            @if(!empty($textLines))
                                @php
                                    $joined = implode(' ', $textLines);
                                @endphp
                                @if(!empty($bulletLines))
                                    <p class="tw-product-spec-heading">{{ $joined }}</p>
                                @elseif(str_starts_with($joined, 'Perawatan:'))
                                    <p class="tw-product-care"><strong>Perawatan:</strong> {{ trim(substr($joined, strlen('Perawatan:'))) }}</p>
                                @else
                                    <p>{{ $joined }}</p>
                                @endif
                            @endif
                            @if(!empty($bulletLines))
                                <ul class="tw-product-spec-list">
                                    @foreach($bulletLines as $bullet)
                                        <li>{{ ltrim(substr($bullet, 2)) }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    </div>
                </section>
            @endif

            @if($product->sizeCharts->count())
                @php
                    $cuttings = $product->sizeCharts
                        ->pluck('cutting')
                        ->filter()
                        ->unique()
                        ->values();
                    $hasMultipleCuttings = $cuttings->count() > 1;
                    $activeCutting = $cuttings->first();
                    $hasShoulder = $product->sizeCharts->contains(fn ($r) => $r->shoulder_cm !== null);
                    $hasSleeve = $product->sizeCharts->contains(fn ($r) => $r->sleeve_cm !== null);
                    $fmtCm = fn ($val) => $val === null
                        ? '-'
                        : rtrim(rtrim(number_format((float) $val, 1, '.', ''), '0'), '.');
                @endphp
                <section class="tw-product-info-card" aria-labelledby="size-chart-title">
                    <div class="tw-size-chart-head">
                        <div>
                            <h2 id="size-chart-title" class="tw-info-card-title" style="margin-bottom:0;">Panduan Ukuran (cm)</h2>
                            @if($cuttings->count() === 1)
                                <p class="tw-size-cutting-sub">Cutting: <strong>{{ $cuttings->first() }}</strong></p>
                            @endif
                        </div>

                        @if($hasMultipleCuttings)
                            <div class="tw-size-tabs" role="tablist" aria-label="Pilih cutting panduan ukuran">
                                @foreach($cuttings as $cutIdx => $cutName)
                                    <button
                                        type="button"
                                        role="tab"
                                        class="tw-size-tab-btn {{ $cutIdx === 0 ? 'is-active' : '' }}"
                                        aria-selected="{{ $cutIdx === 0 ? 'true' : 'false' }}"
                                        data-cutting-tab="{{ $cutName }}"
                                    >
                                        {{ $cutName }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="tw-size-table-scroll">
                        <table class="tw-size-table">
                            <thead>
                                <tr>
                                    <th>Ukuran</th>
                                    <th>Panjang</th>
                                    <th>Lebar Dada</th>
                                    @if($hasShoulder)
                                        <th>Bahu</th>
                                    @endif
                                    @if($hasSleeve)
                                        <th>Lengan</th>
                                    @endif
                                    <th class="tw-size-col-note">Rekomendasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product->sizeCharts as $row)
                                    @php
                                        $hiddenRow = $hasMultipleCuttings && $row->cutting !== $activeCutting;
                                    @endphp
                                    <tr
                                        @if($row->cutting) data-cutting-row="{{ $row->cutting }}" @endif
                                        @if($hiddenRow) hidden @endif
                                    >
                                        <td>
                                            <strong>{{ $row->label }}</strong>
                                            @if($row->notes)
                                                <span class="tw-size-mobile-note">{{ $row->notes }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $fmtCm($row->length_cm) }}</td>
                                        <td>{{ $fmtCm($row->width_cm) }}</td>
                                        @if($hasShoulder)
                                            <td>{{ $fmtCm($row->shoulder_cm) }}</td>
                                        @endif
                                        @if($hasSleeve)
                                            <td>{{ $fmtCm($row->sleeve_cm) }}</td>
                                        @endif
                                        <td class="tw-size-row-note tw-size-col-note">{{ $row->notes ?: '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <p class="tw-size-note">
                        Pengukuran dilakukan datar (<em>flat lay</em>, dalam cm). Lingkar dada = 2 &times; Lebar Dada. Toleransi jahit produksi &plusmn;1&ndash;2 cm.
                    </p>
                </section>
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

        const cuttingTabs = Array.from(document.querySelectorAll('[data-cutting-tab]'));
        const cuttingRows = Array.from(document.querySelectorAll('[data-cutting-row]'));
        const variantSelect = document.getElementById('variant-select');

        function setCutting(cuttingName, syncVariant) {
            if (!cuttingTabs.length) return;
            cuttingTabs.forEach(function (tab) {
                const active = tab.dataset.cuttingTab === cuttingName;
                tab.classList.toggle('is-active', active);
                tab.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            cuttingRows.forEach(function (row) {
                row.hidden = row.dataset.cuttingRow !== cuttingName;
            });
            if (syncVariant && variantSelect) {
                const matchingOpt = Array.from(variantSelect.options).find(function (opt) {
                    return opt.value === cuttingName;
                });
                if (matchingOpt) {
                    variantSelect.value = cuttingName;
                }
            }
        }

        if (cuttingTabs.length) {
            cuttingTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    setCutting(tab.dataset.cuttingTab, true);
                });
            });
        }

        if (variantSelect && cuttingTabs.length) {
            variantSelect.addEventListener('change', function () {
                const selected = variantSelect.value;
                const hasTab = cuttingTabs.some(function (t) {
                    return t.dataset.cuttingTab === selected;
                });
                if (hasTab) {
                    setCutting(selected, false);
                }
            });
        }
    })();
</script>
@endpush
