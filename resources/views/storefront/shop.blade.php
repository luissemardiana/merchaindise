@extends('layouts.app')

@section('title', 'Koleksi')

@section('content')
<main class="tw-page-wrap">
    <section class="tw-page-banner tw-reveal" aria-labelledby="shop-title">
        <h1 id="shop-title">Koleksi MBAUNIFORM</h1>
        <p>Pilih jaket, batik angkatan, kaos harian, atau baju korsa dengan panduan ukuran yang jelas.</p>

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
                    $img = $p->images->first()?->resolved_url ?? match ($p->slug) {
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
                        'baju-korsa' => 'Baju Korsa',
                        default => $p->name,
                    };
                @endphp
                <article class="tw-catalog-card">
                    <a href="{{ route('product', $p->slug) }}" class="tw-catalog-media">
                        <img
                            src="{{ $img }}"
                            alt="{{ $displayName }}"
                            width="640"
                            height="672"
                            @if($loop->first) fetchpriority="high" @else loading="lazy" @endif
                        >
                    </a>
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
