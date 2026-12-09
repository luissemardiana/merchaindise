@extends('layouts.app')

@section('title', 'Koleksi')

@section('content')
<main class="tw-page-wrap">
    <section class="tw-page-banner tw-reveal" aria-labelledby="shop-title">
        <h1 id="shop-title">Koleksi <span class="tw-accent-text">MBAUNIFORM</span></h1>
        <p>Pilih jaket, kemeja korsa, batik angkatan, atau kaos harian dengan panduan ukuran yang jelas.</p>

        <div class="tw-filter-row" role="navigation" aria-label="Filter kategori">
            <a href="{{ route('shop') }}" class="tw-filter-pill {{ !$activeCategory ? 'is-active' : '' }}">Semua</a>
            @foreach($categories as $cat)
                <a href="{{ route('shop', ['category' => $cat->slug]) }}" class="tw-filter-pill {{ $activeCategory === $cat->slug ? 'is-active' : '' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </section>

    @if($products->isEmpty())
        <div class="tw-empty-state" style="background:#ffffff;border:1px solid var(--tw-border);border-radius:18px;">
            <p>Belum ada produk di kategori ini.</p>
            <a href="{{ route('shop') }}" class="tw-btn-dark">Lihat Semua Koleksi</a>
        </div>
    @else
        <div class="tw-catalog-grid">
            @foreach($products as $p)
                @php
                    $fallbackImg = match ($p->slug) {
                        'varsity-triwear-26' => asset('assets/images/hmp-ugm-work-jacket.png'),
                        'batik-akademia' => asset('assets/images/batik-couple.png'),
                        'identity-heavy-tee' => asset('assets/images/kaos-mba-studio.jpg'),
                        'baju-korsa' => asset('assets/images/baju-korsa-studio.jpg'),
                        default => asset('assets/images/custom-apparel.png'),
                    };
                    $displayName = match ($p->slug) {
                        'varsity-triwear-26' => 'Jaket MBA',
                        'batik-akademia' => 'Batik Angkatan',
                        'identity-heavy-tee' => 'Kaos MBA',
                        'baju-korsa' => 'Kemeja Korsa',
                        default => $p->name,
                    };
                    $cardImages = $p->images->isNotEmpty()
                        ? $p->images->map(fn ($im) => [
                            'url' => $im->resolved_url,
                            'alt' => $im->alt_text ?: $displayName,
                        ])->values()->all()
                        : [['url' => $fallbackImg, 'alt' => $displayName]];
                @endphp
                <article class="tw-catalog-card">
                    @if(count($cardImages) > 1)
                        <div class="tw-catalog-media tw-swipe-carousel" data-swipe-carousel>
                            <div class="tw-swipe-track" data-swipe-track tabindex="0" aria-label="Galeri {{ $displayName }}">
                                @foreach($cardImages as $imgIdx => $slide)
                                    <div class="tw-swipe-slide" data-swipe-slide>
                                        <a href="{{ route('product', $p->slug) }}" class="tw-swipe-link" draggable="false">
                                            <img
                                                src="{{ $slide['url'] }}"
                                                alt="{{ $slide['alt'] }}"
                                                width="1024"
                                                height="1024"
                                                draggable="false"
                                                @if($loop->parent->first && $imgIdx === 0) fetchpriority="high" @else loading="lazy" @endif
                                            >
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="tw-swipe-arrow tw-swipe-arrow--prev" data-swipe-prev aria-label="Foto sebelumnya">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                            </button>
                            <button type="button" class="tw-swipe-arrow tw-swipe-arrow--next" data-swipe-next aria-label="Foto berikutnya">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                            </button>
                            <div class="tw-swipe-dots" aria-label="Indikator foto">
                                @foreach($cardImages as $imgIdx => $slide)
                                    <button type="button" class="tw-swipe-dot {{ $imgIdx === 0 ? 'is-active' : '' }}" data-swipe-dot="{{ $imgIdx }}" aria-label="Tampilkan foto {{ $imgIdx + 1 }}" aria-pressed="{{ $imgIdx === 0 ? 'true' : 'false' }}"></button>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ route('product', $p->slug) }}" class="tw-catalog-media">
                            <img
                                src="{{ $cardImages[0]['url'] }}"
                                alt="{{ $cardImages[0]['alt'] }}"
                                width="640"
                                height="640"
                                @if($loop->first) fetchpriority="high" @else loading="lazy" @endif
                            >
                        </a>
                    @endif
                    <div class="tw-catalog-body">
                        <div>
                            <p class="tw-catalog-cat">{{ $p->category?->name ?? 'Koleksi' }}</p>
                            <h2 class="tw-catalog-title">{{ $displayName }}</h2>
                            @if($p->material)
                                <p class="tw-catalog-desc">{{ $p->material }}</p>
                            @endif
                        </div>
                        <div class="tw-catalog-foot">
                            <strong class="tw-catalog-price">Rp {{ number_format((float) $p->price, 0, ',', '.') }}</strong>
                            <a href="{{ route('product', $p->slug) }}" class="tw-btn-sm">Detail</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</main>
@endsection
