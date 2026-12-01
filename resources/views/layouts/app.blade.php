<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'TRIWEAR') — TRIWEAR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @stack('styles')
</head>
<body class="bg-[#f5f6f8] text-[#101b35]">
    <div class="announcement"><span>PRE-ORDER CAMPUS COLLECTION — Pesan sekarang, tampilkan identitasmu.</span></div>

    @php
        $cartCount = collect(session('cart', []))->sum('quantity');
    @endphp

    <header class="site-header">
        <a class="brand" href="{{ route('home') }}">TRI<span>WEAR</span></a>
        <button class="mobile-menu" aria-label="Buka menu" data-menu-toggle><i data-lucide="menu"></i></button>
        <nav data-nav>
            <a href="{{ route('shop') }}">Shop</a>
            <a href="{{ route('track') }}">Track Order</a>
            <a href="{{ route('custom.order') }}">Custom</a>
            <a class="cart-link" href="{{ route('cart') }}">
                <i data-lucide="shopping-bag"></i>
                <span>Cart</span>
                <b id="cart-count">{{ $cartCount }}</b>
            </a>
        </nav>
    </header>

    @if(session('success'))
        <div class="max-w-5xl mx-auto px-4 mt-4">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @yield('content')

    <footer class="bg-[#101b35] text-white/80 py-10 mt-16">
        <div class="max-w-6xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm">
            <div><strong class="text-white tracking-wider">TRIWEAR</strong> — Campus Merchandise Collection</div>
            <div class="flex gap-6">
                <a href="{{ route('shop') }}" class="hover:text-white">Koleksi</a>
                <a href="{{ route('track') }}" class="hover:text-white">Lacak Pesanan</a>
                <a href="/admin" class="hover:text-white">Admin Panel</a>
            </div>
        </div>
    </footer>

    <script>
        if (window.lucide) { lucide.createIcons(); }
    </script>
    @stack('scripts')
</body>
</html>
