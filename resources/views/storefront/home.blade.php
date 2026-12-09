@extends('layouts.app')

@section('title', 'Koleksi Merchandise Kampus')

@section('content')
<main>
    {{-- Section 1: Framed Rounded Hero + Blur-In Reveal --}}
    <section class="tw-hero-wrap tw-snap-section" aria-labelledby="hero-title">
        <div class="tw-hero-frame-card">
            <picture class="tw-hero-picture" aria-hidden="true">
                <source
                    media="(max-width: 767px)"
                    srcset="{{ asset('assets/images/hero-studio-mobile.jpg') }}?v={{ filemtime(public_path('assets/images/hero-studio-mobile.jpg')) }}"
                    width="864"
                    height="1152"
                >
                <img
                    class="tw-hero-bg-img"
                    src="{{ asset('assets/images/hero-studio-rack.jpg') }}?v={{ filemtime(public_path('assets/images/hero-studio-rack.jpg')) }}"
                    alt=""
                    width="1344"
                    height="756"
                    fetchpriority="high"
                    aria-hidden="true"
                >
            </picture>
            <div class="tw-hero-scrim" aria-hidden="true"></div>
            <div class="tw-hero-center tw-reveal">
                <h1 id="hero-title" class="tw-hero-title">
                    Uniform Shows<br>
                    <em>Who</em> You Are.
                </h1>
                <div class="tw-hero-actions">
                    <a class="tw-btn-dark" href="#showcase">Lihat Koleksi</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Running Text --}}
    @php
        $marqueeItems = array_values(array_filter([
            'Official Merchandise MBA FEB UGM — Jaket MBA, Kemeja Korsa, Batik Angkatan & Kaos MBA',
            'Pemesanan Resmi Terbuka · Ukuran Lengkap S hingga XXXL dengan Panduan Size Chart',
            'Bisa Diambil Langsung di Kampus MM UGM (Tanpa Ongkir) atau Dikirim ke Alamat',
            Route::has('custom.order') ? 'Melayani Custom Apparel untuk Himpunan, Organisasi & Angkatan' : null,
            'Konfirmasi Pesanan & Pembayaran Praktis via Transfer Bank atau QRIS melalui WhatsApp Admin',
        ]));
    @endphp
    <section class="tw-marquee-bar" aria-label="Informasi berjalan">
        <div class="tw-marquee-viewport">
            <div class="tw-marquee-track" id="tw-marquee-track">
                @for($repeat = 0; $repeat < 2; $repeat++)
                    <div class="tw-marquee-group" @if($repeat === 1) aria-hidden="true" @endif>
                        @foreach($marqueeItems as $item)
                            <span>{{ $item }}</span>
                            <span class="tw-marquee-sep" aria-hidden="true">&bull;</span>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- Section 2: Interactive Tabbed Showcase (adapted from video 00:04-00:08) --}}
    @php
        $tabItems = [];
        foreach ($featured->take(4) as $p) {
            $fallbackImg = match ($p->slug) {
                'varsity-triwear-26' => asset('assets/images/hmp-ugm-work-jacket.png'),
                'batik-akademia' => asset('assets/images/batik-couple.png'),
                'identity-heavy-tee' => asset('assets/images/kaos-mba-studio.jpg'),
                'baju-korsa' => asset('assets/images/baju-korsa-studio.jpg'),
                default => asset('assets/images/custom-apparel.png'),
            };
            $displayTitle = match ($p->slug) {
                'varsity-triwear-26' => 'Jaket MBA',
                'batik-akademia' => 'Batik Angkatan',
                'identity-heavy-tee' => 'Kaos MBA',
                'baju-korsa' => 'Kemeja Korsa',
                default => $p->name,
            };
            $gallery = $p->images->isNotEmpty()
                ? $p->images->map(fn ($im) => [
                    'url' => $im->resolved_url,
                    'alt' => $im->alt_text ?: $displayTitle,
                ])->values()->all()
                : [['url' => $fallbackImg, 'alt' => $displayTitle]];
            $normalizedDesc = trim(str_replace(["\r\n", "\r"], "\n", (string) $p->description));
            $summaryDesc = $normalizedDesc !== ''
                ? trim(\Illuminate\Support\Str::before($normalizedDesc, "\n\n"))
                : 'Koleksi apparel kampus dengan potongan terukur dan bahan pilihan.';
            $tabItems[] = [
                'id' => 'tab-' . $p->slug,
                'label' => $displayTitle,
                'sub' => $p->category?->name ?? 'Koleksi',
                'title' => $displayTitle,
                'desc' => $summaryDesc,
                'meta' => $p->material ? 'Bahan: ' . $p->material : 'Stok tersedia: ' . $p->stock,
                'price' => 'Rp ' . number_format((float) $p->price, 0, ',', '.'),
                'cta' => 'Pilih Ukuran & Pesan',
                'href' => route('product', $p->slug),
                'images' => $gallery,
            ];
        }
    @endphp

    <section id="showcase" class="tw-split-section tw-snap-section" aria-labelledby="showcase-banner-title">
        <div class="tw-split-banner">
            <h2 id="showcase-banner-title">
                Pilih potongan yang <span class="tw-accent-text">pas</span>,<br>
                sesuaikan dengan <span class="tw-accent-text">gayamu</span>
            </h2>
        </div>

        <div class="tw-split-body">
            <div class="tw-split-left">
                <div class="tw-tabs" role="tablist" aria-label="Kategori koleksi MBAUNIFORM">
                    @foreach($tabItems as $idx => $tab)
                        <button
                            type="button"
                            role="tab"
                            class="tw-tab-btn {{ $idx === 0 ? 'is-active' : '' }}"
                            id="btn-{{ $tab['id'] }}"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            aria-controls="panel-{{ $tab['id'] }}"
                            data-tab-target="{{ $tab['id'] }}"
                        >
                            <strong>{{ $tab['label'] }}</strong>
                            <span>{{ $tab['sub'] }}</span>
                        </button>
                    @endforeach
                </div>

                @foreach($tabItems as $idx => $tab)
                    <div
                        class="tw-tab-copy {{ $idx === 0 ? 'is-active' : '' }}"
                        id="panel-{{ $tab['id'] }}"
                        role="tabpanel"
                        aria-labelledby="btn-{{ $tab['id'] }}"
                        data-tab-panel="{{ $tab['id'] }}"
                        @if($idx !== 0) hidden @endif
                    >
                        <h3>{{ $tab['title'] }}</h3>
                        <p class="tw-tab-desc">{{ $tab['desc'] }}</p>
                        <p class="tw-tab-meta">{{ $tab['meta'] }}</p>
                        <a class="tw-btn-dark" href="{{ $tab['href'] }}">{{ $tab['cta'] }}</a>
                    </div>
                @endforeach
            </div>

            <div class="tw-split-right">
                @foreach($tabItems as $idx => $tab)
                    <div
                        class="tw-stage-card {{ $idx === 0 ? 'is-active' : '' }}"
                        data-tab-visual="{{ $tab['id'] }}"
                        @if($idx !== 0) hidden @endif
                    >
                        <div class="tw-stage-inner">
                            <div class="tw-swipe-carousel" data-swipe-carousel>
                                <div class="tw-swipe-track" data-swipe-track tabindex="0" aria-label="Galeri {{ $tab['title'] }}">
                                    @foreach($tab['images'] as $imgIdx => $slide)
                                        <div class="tw-swipe-slide" data-swipe-slide>
                                            <img
                                                src="{{ $slide['url'] }}"
                                                alt="{{ $slide['alt'] }}"
                                                width="1024"
                                                height="1024"
                                                draggable="false"
                                                @if($idx === 0 && $imgIdx === 0) fetchpriority="high" @else loading="lazy" @endif
                                            >
                                        </div>
                                    @endforeach
                                </div>
                                @if(count($tab['images']) > 1)
                                    <button type="button" class="tw-swipe-arrow tw-swipe-arrow--prev" data-swipe-prev aria-label="Foto sebelumnya">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                                    </button>
                                    <button type="button" class="tw-swipe-arrow tw-swipe-arrow--next" data-swipe-next aria-label="Foto berikutnya">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                                    </button>
                                    <div class="tw-swipe-dots" aria-label="Indikator foto">
                                        @foreach($tab['images'] as $imgIdx => $slide)
                                            <button type="button" class="tw-swipe-dot {{ $imgIdx === 0 ? 'is-active' : '' }}" data-swipe-dot="{{ $imgIdx }}" aria-label="Tampilkan foto {{ $imgIdx + 1 }}" aria-pressed="{{ $imgIdx === 0 ? 'true' : 'false' }}"></button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <a class="tw-stage-caption" href="{{ $tab['href'] }}" aria-label="Lihat detail {{ $tab['label'] }}, harga {{ $tab['price'] }}">
                                <span class="tw-stage-caption-title">{{ $tab['label'] }}</span>
                                <strong class="tw-stage-caption-price">{{ $tab['price'] }}</strong>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
    (function () {
        const tabs = Array.from(document.querySelectorAll('[data-tab-target]'));
        const panels = Array.from(document.querySelectorAll('[data-tab-panel]'));
        const visuals = Array.from(document.querySelectorAll('[data-tab-visual]'));

        function activateTab(targetId) {
            tabs.forEach(function (t) {
                const active = t.dataset.tabTarget === targetId;
                t.classList.toggle('is-active', active);
                t.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            panels.forEach(function (p) {
                const active = p.dataset.tabPanel === targetId;
                p.hidden = !active;
                p.classList.toggle('is-active', active);
            });
            visuals.forEach(function (v) {
                const active = v.dataset.tabVisual === targetId;
                v.hidden = !active;
                v.classList.toggle('is-active', active);
            });
        }

        tabs.forEach(function (tab, index) {
            tab.addEventListener('click', function () {
                activateTab(tab.dataset.tabTarget);
            });
            tab.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowRight') {
                    const next = tabs[(index + 1) % tabs.length];
                    next.focus();
                    activateTab(next.dataset.tabTarget);
                } else if (e.key === 'ArrowLeft') {
                    const prev = tabs[(index - 1 + tabs.length) % tabs.length];
                    prev.focus();
                    activateTab(prev.dataset.tabTarget);
                }
            });
        });
    })();
</script>
@endpush
