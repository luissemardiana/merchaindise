@extends('layouts.app')

@php
    $displayName = match ($product->slug) {
        'varsity-triwear-26' => 'Jaket MBA',
        'batik-akademia' => 'Batik Angkatan',
        'identity-heavy-tee' => 'Kaos MBA',
        'baju-korsa' => 'Kemeja Korsa',
        default => $product->name,
    };
    $mainImg = $product->images->first()?->resolved_url ?? match ($product->slug) {
        'varsity-triwear-26' => asset('assets/images/hmp-ugm-work-jacket.png'),
        'batik-akademia' => asset('assets/images/batik-couple.png'),
        'identity-heavy-tee' => asset('assets/images/kaos-mba-studio.jpg'),
        'baju-korsa' => asset('assets/images/baju-korsa-studio.jpg'),
        default => asset('assets/images/custom-apparel.png'),
    };
    $galleryImages = $product->images->isNotEmpty()
        ? $product->images->map(fn ($img) => [
            'url' => $img->resolved_url,
            'alt' => $img->alt_text ?: $displayName,
        ])->values()
        : collect([[
            'url' => $mainImg,
            'alt' => $displayName,
        ]]);
@endphp

@section('title', $displayName)

@section('content')
<main class="tw-page-wrap">
    <a href="{{ route('shop') }}" class="tw-back-link">&larr; Kembali ke Koleksi</a>

    <div class="tw-product-layout">
        <div class="tw-gallery-stage tw-reveal">
            <div class="tw-gallery-main">
                <div id="product-gallery-carousel" class="tw-swipe-carousel" data-swipe-carousel>
                    <div class="tw-swipe-track" data-swipe-track tabindex="0" aria-label="Galeri foto {{ $displayName }}">
                        @foreach($galleryImages as $idx => $img)
                            <div class="tw-swipe-slide" data-swipe-slide>
                                <img
                                    @if($idx === 0) id="main-product-img" @endif
                                    src="{{ $img['url'] }}"
                                    alt="{{ $img['alt'] }}"
                                    width="1024"
                                    height="1024"
                                    draggable="false"
                                    @if($idx === 0) fetchpriority="high" @else loading="lazy" @endif
                                >
                            </div>
                        @endforeach
                    </div>

                    @if($galleryImages->count() > 1)
                        <button type="button" class="tw-swipe-arrow tw-swipe-arrow--prev" data-swipe-prev aria-label="Foto sebelumnya">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                        </button>
                        <button type="button" class="tw-swipe-arrow tw-swipe-arrow--next" data-swipe-next aria-label="Foto berikutnya">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                        </button>
                        <div class="tw-swipe-dots" aria-label="Indikator foto">
                            @foreach($galleryImages as $idx => $img)
                                <button type="button" class="tw-swipe-dot {{ $idx === 0 ? 'is-active' : '' }}" data-swipe-dot="{{ $idx }}" aria-label="Tampilkan {{ $img['alt'] }}" aria-pressed="{{ $idx === 0 ? 'true' : 'false' }}"></button>
                            @endforeach
                        </div>
                    @endif

                    <button
                        type="button"
                        id="mobile-img-preview-btn"
                        class="tw-gallery-zoom-btn"
                        aria-label="Perbesar preview foto {{ $displayName }}"
                    >
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            <line x1="11" y1="8" x2="11" y2="14"/>
                            <line x1="8" y1="11" x2="14" y2="11"/>
                        </svg>
                        <span>Perbesar</span>
                    </button>
                </div>
            </div>

            @if($galleryImages->count() > 1)
                <div class="tw-gallery-thumbs" role="group" aria-label="Galeri foto {{ $displayName }}">
                    @foreach($galleryImages as $idx => $img)
                        <button
                            type="button"
                            class="tw-thumb-btn {{ $idx === 0 ? 'is-active' : '' }}"
                            data-thumb-src="{{ $img['url'] }}"
                            data-thumb-alt="{{ $img['alt'] }}"
                            data-thumb-index="{{ $idx }}"
                            aria-label="Tampilkan {{ $img['alt'] }}"
                        >
                            <img src="{{ $img['url'] }}" alt="{{ $img['alt'] }}">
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
            @endphp

            <section class="tw-product-panel" aria-label="Informasi pembelian produk">
                <p class="tw-product-panel-cat">{{ $product->category?->name ?? 'Koleksi' }}</p>
                <h1>{{ $displayName }}</h1>
                <p class="tw-product-panel-price">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>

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

            @if($product->material || !empty($descBlocks))
                <section class="tw-product-info-card tw-mobile-accordion" data-mobile-accordion aria-labelledby="spec-card-title">
                    <h2 id="spec-card-title" class="tw-accordion-heading">
                        <button
                            type="button"
                            class="tw-accordion-trigger"
                            aria-expanded="false"
                            aria-controls="spec-card-body"
                            data-accordion-trigger
                        >
                            <span>Deskripsi &amp; Spesifikasi</span>
                            <svg class="tw-accordion-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </button>
                    </h2>

                    <div id="spec-card-body" class="tw-accordion-body" data-accordion-body>
                        @if($product->material)
                            <div class="tw-product-material">
                                <span class="tw-material-label">Bahan Utama</span>
                                <strong>{{ $product->material }}</strong>
                            </div>
                        @endif

                        @if(!empty($descBlocks))
                            <div class="tw-product-desc-rich">
                                @foreach($descBlocks as $block)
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
                        @endif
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
                <section class="tw-product-info-card tw-mobile-accordion" data-mobile-accordion aria-labelledby="size-chart-title">
                    <h2 id="size-chart-title" class="tw-accordion-heading">
                        <button
                            type="button"
                            class="tw-accordion-trigger"
                            aria-expanded="false"
                            aria-controls="size-chart-body"
                            data-accordion-trigger
                        >
                            <span>Panduan Ukuran (cm)</span>
                            <svg class="tw-accordion-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </button>
                    </h2>

                    <div id="size-chart-body" class="tw-accordion-body" data-accordion-body>
                        @if($cuttings->count() === 1 || $hasMultipleCuttings)
                            <div class="tw-size-chart-controls">
                                @if($cuttings->count() === 1)
                                    <p class="tw-size-cutting-sub" style="margin:0;">Cutting: <strong>{{ $cuttings->first() }}</strong></p>
                                @endif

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
                        @endif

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
                    </div>
                </section>
            @endif
        </div>
    </div>
</main>

<div
    id="mobile-img-lightbox"
    class="tw-lightbox"
    role="dialog"
    aria-modal="true"
    aria-label="Preview foto {{ $displayName }}"
    hidden
>
    <div class="tw-lightbox-bar">
        <div class="tw-lightbox-title-wrap">
            <strong class="tw-lightbox-title">{{ $displayName }}</strong>
            <span id="lightbox-counter" class="tw-lightbox-counter" @if($galleryImages->count() <= 1) hidden @endif>
                1 / {{ $galleryImages->count() }}
            </span>
        </div>
        <div class="tw-lightbox-controls">
            <button type="button" id="lightbox-zoom-btn" class="tw-lightbox-icon-btn" aria-label="Perbesar atau perkecil gambar">
                Zoom
            </button>
            <button type="button" id="lightbox-close-btn" class="tw-lightbox-close-btn" aria-label="Tutup preview">
                &times;
            </button>
        </div>
    </div>

    <div id="lightbox-stage" class="tw-lightbox-stage">
        <img id="lightbox-img" src="{{ $mainImg }}" alt="{{ $displayName }}">
    </div>

    @if($galleryImages->count() > 1)
        <div class="tw-lightbox-footer">
            <button type="button" id="lightbox-prev-btn" class="tw-lightbox-nav-btn" aria-label="Foto sebelumnya">&larr; Sebelumnya</button>
            <button type="button" id="lightbox-next-btn" class="tw-lightbox-nav-btn" aria-label="Foto berikutnya">Berikutnya &rarr;</button>
        </div>
    @endif
</div>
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
        const galleryCarousel = document.getElementById('product-gallery-carousel');
        const thumbBtns = Array.from(document.querySelectorAll('[data-thumb-src]'));
        const galleryItems = @json($galleryImages);
        let activeImageIndex = 0;

        function syncThumbUi(idx) {
            activeImageIndex = ((idx % galleryItems.length) + galleryItems.length) % galleryItems.length;
            thumbBtns.forEach(function (b, bIdx) {
                b.classList.toggle('is-active', bIdx === activeImageIndex);
            });
        }

        function selectGalleryIndex(idx, syncCarousel) {
            if (!galleryItems.length) return;
            syncThumbUi(idx);
            if (syncCarousel !== false && galleryCarousel && typeof galleryCarousel._goToSlide === 'function') {
                galleryCarousel._goToSlide(activeImageIndex);
            }
        }

        if (galleryCarousel) {
            galleryCarousel.addEventListener('tw:slidechange', function (e) {
                if (e.detail && typeof e.detail.index === 'number') {
                    syncThumbUi(e.detail.index);
                }
            });
        }

        thumbBtns.forEach(function (btn, idx) {
            btn.addEventListener('click', function () {
                selectGalleryIndex(idx, true);
            });
        });

        const mobileMediaQuery = window.matchMedia('(max-width: 919px)');
        const previewBtn = document.getElementById('mobile-img-preview-btn');
        const lightbox = document.getElementById('mobile-img-lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        const lightboxStage = document.getElementById('lightbox-stage');
        const lightboxCounter = document.getElementById('lightbox-counter');
        const lightboxZoomBtn = document.getElementById('lightbox-zoom-btn');
        const lightboxCloseBtn = document.getElementById('lightbox-close-btn');
        const lightboxPrevBtn = document.getElementById('lightbox-prev-btn');
        const lightboxNextBtn = document.getElementById('lightbox-next-btn');
        let isZoomed = false;

        function updateLightboxImage() {
            if (!lightboxImg) return;
            const item = galleryItems[activeImageIndex] || {
                url: mainImg ? mainImg.src : '',
                alt: mainImg ? mainImg.alt : '',
            };
            lightboxImg.src = item.url;
            lightboxImg.alt = item.alt;
            if (lightboxCounter && galleryItems.length > 1) {
                lightboxCounter.textContent = (activeImageIndex + 1) + ' / ' + galleryItems.length;
            }
        }

        function setZoom(zoomed) {
            isZoomed = zoomed;
            if (lightboxStage) {
                lightboxStage.classList.toggle('is-zoomed', zoomed);
            }
            if (lightboxZoomBtn) {
                lightboxZoomBtn.textContent = zoomed ? '1x' : 'Zoom';
                lightboxZoomBtn.classList.toggle('is-active', zoomed);
            }
        }

        function openLightbox() {
            if (!mobileMediaQuery.matches || !lightbox) return;
            updateLightboxImage();
            setZoom(false);
            lightbox.hidden = false;
            document.body.style.overflow = 'hidden';
            if (lightboxCloseBtn) lightboxCloseBtn.focus();
        }

        function closeLightbox() {
            if (!lightbox || lightbox.hidden) return;
            lightbox.hidden = true;
            setZoom(false);
            document.body.style.overflow = '';
            if (previewBtn) previewBtn.focus();
        }

        if (previewBtn && lightbox) {
            previewBtn.addEventListener('click', function () {
                if (mobileMediaQuery.matches) {
                    openLightbox();
                }
            });

            if (lightboxCloseBtn) {
                lightboxCloseBtn.addEventListener('click', closeLightbox);
            }

            if (lightboxZoomBtn) {
                lightboxZoomBtn.addEventListener('click', function () {
                    setZoom(!isZoomed);
                });
            }

            if (lightboxImg) {
                lightboxImg.addEventListener('click', function (e) {
                    e.stopPropagation();
                    setZoom(!isZoomed);
                });
            }

            if (lightboxStage) {
                lightboxStage.addEventListener('click', function (e) {
                    if (e.target === lightboxStage) {
                        closeLightbox();
                    }
                });
            }

            if (lightboxPrevBtn) {
                lightboxPrevBtn.addEventListener('click', function () {
                    selectGalleryIndex(activeImageIndex - 1);
                    updateLightboxImage();
                    setZoom(false);
                });
            }

            if (lightboxNextBtn) {
                lightboxNextBtn.addEventListener('click', function () {
                    selectGalleryIndex(activeImageIndex + 1);
                    updateLightboxImage();
                    setZoom(false);
                });
            }

            let touchStartX = 0;
            if (lightboxStage && galleryItems.length > 1) {
                lightboxStage.addEventListener('touchstart', function (e) {
                    if (isZoomed || e.touches.length !== 1) return;
                    touchStartX = e.touches[0].clientX;
                }, { passive: true });
                lightboxStage.addEventListener('touchend', function (e) {
                    if (isZoomed || !touchStartX || e.changedTouches.length !== 1) return;
                    const deltaX = e.changedTouches[0].clientX - touchStartX;
                    touchStartX = 0;
                    if (Math.abs(deltaX) > 48) {
                        selectGalleryIndex(activeImageIndex + (deltaX < 0 ? 1 : -1));
                        updateLightboxImage();
                    }
                }, { passive: true });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !lightbox.hidden) {
                    closeLightbox();
                }
            });

            mobileMediaQuery.addEventListener('change', function (e) {
                if (!e.matches) {
                    closeLightbox();
                }
            });
        }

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

        const accordions = Array.from(document.querySelectorAll('[data-mobile-accordion]'));
        function syncAccordionsForViewport() {
            const isMobile = mobileMediaQuery.matches;
            accordions.forEach(function (card) {
                const trigger = card.querySelector('[data-accordion-trigger]');
                if (!trigger) return;
                if (!isMobile) {
                    trigger.setAttribute('aria-expanded', 'true');
                } else {
                    trigger.setAttribute('aria-expanded', card.classList.contains('is-open') ? 'true' : 'false');
                }
            });
        }

        accordions.forEach(function (card) {
            const trigger = card.querySelector('[data-accordion-trigger]');
            if (!trigger) return;
            trigger.addEventListener('click', function () {
                if (!mobileMediaQuery.matches) return;
                const nextOpen = !card.classList.contains('is-open');
                card.classList.toggle('is-open', nextOpen);
                trigger.setAttribute('aria-expanded', nextOpen ? 'true' : 'false');
            });
        });

        mobileMediaQuery.addEventListener('change', syncAccordionsForViewport);
        syncAccordionsForViewport();
    })();
</script>
@endpush
