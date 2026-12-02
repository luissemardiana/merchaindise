@extends('layouts.app')

@section('title', 'Koleksi Merchandise Kampus')

@section('content')
<main>
    {{-- Section 1: Framed Rounded Hero + Blur-In Reveal --}}
    <section class="tw-hero-wrap tw-snap-section" aria-labelledby="hero-title">
        <div class="tw-hero-frame-card">
            <img
                class="tw-hero-bg-img"
                src="{{ asset('assets/images/custom-apparel.png') }}"
                alt=""
                width="1200"
                height="900"
                fetchpriority="high"
                aria-hidden="true"
            >
            <div class="tw-hero-scrim" aria-hidden="true"></div>
            <div class="tw-hero-center tw-reveal">
                <h1 id="hero-title" class="tw-hero-title">
                    Wear what<br>
                    <em>moves</em> you.
                </h1>
                <p class="tw-hero-lead">
                    Tiga essential pieces untuk membawa identitas kampusmu. Dibuat dengan material yang terasa istimewa dan desain yang tidak cepat usang.
                </p>
                <div class="tw-hero-actions">
                    <a class="tw-btn-dark" href="#showcase">Lihat Koleksi</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Running Text --}}
    @php
        $marqueeItems = [
            'Pre-order JaketMBA dibuka 1-5 November 2026',
            'Koleksi MBAUNIFORM: JaketMBA, Batik Angkatan & KaosMBA',
            'Melayani Custom Apparel untuk Himpunan, Organisasi & Angkatan',
            'Tersedia Pilihan Cutting, Motif & Panduan Size Chart Lengkap',
        ];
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
        foreach ($featured->take(3) as $p) {
            $img = $p->images->first()?->resolved_url ?? match ($p->slug) {
                'varsity-triwear-26' => asset('assets/images/hmp-ugm-work-jacket.png'),
                'batik-akademia' => asset('assets/images/batik-couple.png'),
                default => asset('assets/images/custom-apparel.png'),
            };
            $displayTitle = match ($p->slug) {
                'varsity-triwear-26' => 'JaketMBA',
                'batik-akademia' => 'Batik Angkatan',
                'identity-heavy-tee' => 'KaosMBA',
                default => $p->name,
            };
            $tabItems[] = [
                'id' => 'tab-' . $p->slug,
                'label' => $displayTitle,
                'sub' => $p->category?->name ?? 'Koleksi',
                'title' => $displayTitle,
                'desc' => $p->description ?: 'Koleksi apparel kampus dengan potongan terukur dan bahan pilihan.',
                'meta' => $p->material ? 'Bahan: ' . $p->material : 'Stok tersedia: ' . $p->stock,
                'price' => 'Rp ' . number_format((float) $p->price, 0, ',', '.'),
                'cta' => 'Pilih Ukuran & Pesan',
                'href' => route('product', $p->slug),
                'image' => $img,
            ];
        }
        $tabItems[] = [
            'id' => 'tab-custom',
            'label' => 'Custom',
            'sub' => 'Organisasi & Angkatan',
            'title' => 'Custom Apparel',
            'desc' => 'Buat jaket himpunan, batik angkatan, atau kaos kepanitiaan dengan desain dan pilihan bahan sesuai kebutuhan organisasimu.',
            'meta' => 'Konsultasi desain, bahan, dan estimasi produksi',
            'price' => 'Sesuai Kebutuhan',
            'cta' => 'Mulai Custom Order',
            'href' => route('custom.order'),
            'image' => asset('assets/images/custom-apparel.png'),
        ];
    @endphp

    <section id="showcase" class="tw-split-section tw-snap-section" aria-labelledby="showcase-banner-title">
        <div class="tw-split-banner">
            <h2 id="showcase-banner-title">
                Pilih potongan yang pas,<br>
                sesuaikan dengan gayamu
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
                            <img
                                src="{{ $tab['image'] }}"
                                alt="{{ $tab['title'] }}"
                                width="720"
                                height="840"
                                loading="lazy"
                            >
                            <div class="tw-stage-caption">
                                <span>{{ $tab['label'] }}</span>
                                <strong>{{ $tab['price'] }}</strong>
                            </div>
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
