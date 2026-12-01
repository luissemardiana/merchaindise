@extends('layouts.app')

@section('title', 'Wear Your Identity')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/redesign.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/home-cleanup.css') }}">
@endpush

@section('content')
<main class="home-redesign">
    <section class="new-hero hero-text-only" aria-labelledby="hero-title">
        <div class="new-hero-copy">
            <p class="new-eyebrow">TRIWEAR / CAMPUS COLLECTION</p>
            <h1 id="hero-title">Wear what<br><em>moves</em> you.</h1>
            <p>Tiga essential pieces untuk membawa identitas kampusmu. Dibuat dengan material yang terasa istimewa dan desain yang tidak cepat usang.</p>
            <div class="new-actions">
                <a class="new-btn gold" href="#products">Lihat koleksi</a>
            </div>
        </div>
    </section>

    <section id="products" class="new-products" aria-labelledby="products-title">
        <div class="new-heading">
            <div>
                <p class="new-eyebrow">THE EDIT / 03 PIECES</p>
                <h2 id="products-title">The essential<br>campus uniform.</h2>
            </div>
        </div>
        <div class="new-grid">
            @foreach($featured as $index => $p)
                @php
                    $isHmpJacket = $p->slug === 'varsity-triwear-26';
                    $cardImage = $isHmpJacket
                        ? asset('assets/images/hmp-ugm-work-jacket.png')
                        : ($p->images->first()?->image_url ?? asset('assets/images/batik-couple.png'));
                @endphp
                <article class="new-card">
                    <a class="new-image" href="{{ route('product', $p->slug) }}">
                        <span>0{{ $index + 1 }}</span>
                        <img src="{{ $cardImage }}" alt="{{ $p->name }}">
                        <b>Lihat detail</b>
                    </a>
                    <div>
                        <small>{{ $p->category?->name ?? 'Merchandise' }}</small>
                        <h3>{{ $p->name }}</h3>
                        <footer>
                            <strong>Rp {{ number_format((float)$p->price, 0, ',', '.') }}</strong>
                            <a href="{{ route('product', $p->slug) }}" aria-label="Lihat {{ $p->name }}">
                                <i data-lucide="plus"></i>
                            </a>
                        </footer>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="new-custom">
        <div>
            <p class="new-eyebrow">FOR YOUR COLLECTIVE</p>
            <h2>Your story.<br>Your <em>uniform.</em></h2>
        </div>
        <div>
            <p>Punya desain sendiri untuk organisasi, himpunan, atau angkatan? Konsultasikan dengan tim kami dan buat koleksimu terasa personal.</p>
            <a class="new-btn gold" href="{{ route('custom.order') }}">Mulai custom order</a>
        </div>
    </section>
</main>
@endsection
