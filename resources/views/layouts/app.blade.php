<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'MBAUNIFORM') | MBAUNIFORM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..800;1,9..40,400..700&display=swap" rel="stylesheet">
    @unless(request()->routeIs('home'))
        <script src="https://cdn.tailwindcss.com"></script>
    @endunless
    <link rel="stylesheet" href="{{ asset('assets/css/triwear-landing.css') }}">
    @stack('styles')
</head>
<body class="tw-body @if(request()->routeIs('home')) tw-home-canvas @endif">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    @php
        $cartCount = collect(session('cart', []))->sum('quantity');
    @endphp

    <header class="tw-header">
        <div class="tw-header-inner">
            <a class="tw-brand" href="{{ route('home') }}">
                <svg class="tw-brand-mark" width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect width="24" height="24" rx="6" fill="#141414"/>
                    <path d="M6.5 16.5V7.5L12 13L17.5 7.5V16.5" stroke="#ffffff" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>MBAUNIFORM</span>
            </a>

            <nav class="tw-nav-pill" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                <a href="{{ route('shop') }}" @if(request()->routeIs('shop', 'product')) aria-current="page" @endif>Koleksi</a>
                <a href="{{ route('custom.order') }}" @if(request()->routeIs('custom.order')) aria-current="page" @endif>Custom</a>
                <a href="{{ route('track') }}" @if(request()->routeIs('track', 'payment.proof')) aria-current="page" @endif>Lacak Pesanan</a>
            </nav>

            <div class="tw-header-actions">
                <a class="tw-cart-pill" href="{{ route('cart') }}" aria-label="Keranjang belanja, {{ $cartCount }} item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                    <span>Keranjang</span>
                    <span class="tw-cart-count" id="cart-count">{{ $cartCount }}</span>
                </a>
                <button type="button" class="tw-menu-toggle" id="mobile-menu-btn" aria-expanded="false" aria-controls="mobile-drawer">
                    <span>Menu</span>
                </button>
            </div>
        </div>

        <div class="tw-mobile-drawer" id="mobile-drawer" hidden>
            <nav aria-label="Navigasi mobile">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('shop') }}">Koleksi</a>
                <a href="{{ route('custom.order') }}">Custom</a>
                <a href="{{ route('track') }}">Lacak Pesanan</a>
            </nav>
        </div>
    </header>

    @if(session('success'))
        <div class="tw-container" style="margin-top: 16px;">
            <div role="status" style="background:#ecfdf5;border:1px solid #10b981;color:#065f46;padding:12px 16px;font-size:0.9rem;font-weight:500;border-radius:8px;">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <div id="main-content">
        @yield('content')
    </div>

    @php
        $footerWa = \App\Models\SiteSetting::getValue('whatsapp_number', '6285600604388');
    @endphp
    <footer class="tw-footer">
        <div class="tw-container tw-footer-inner">
            <div>
                <div class="tw-footer-brand">MBAUNIFORM</div>
                <p class="tw-footer-tagline">Jaket kampus, batik angkatan, dan custom apparel untuk organisasi.</p>
            </div>
            <nav class="tw-footer-links" aria-label="Tautan footer">
                <a href="{{ route('shop') }}">Koleksi</a>
                <a href="{{ route('custom.order') }}">Custom</a>
                <a href="{{ route('track') }}">Lacak Pesanan</a>
                <a href="{{ route('cart') }}">Keranjang</a>
                <a href="https://wa.me/{{ rawurlencode($footerWa) }}" target="_blank" rel="noopener">WhatsApp Admin</a>
            </nav>
        </div>
    </footer>

    <script>
        (function () {
            const btn = document.getElementById('mobile-menu-btn');
            const drawer = document.getElementById('mobile-drawer');
            if (!btn || !drawer) return;

            function setOpen(open) {
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                drawer.hidden = !open;
                drawer.classList.toggle('is-open', open);
            }

            btn.addEventListener('click', function () {
                const isOpen = btn.getAttribute('aria-expanded') === 'true';
                setOpen(!isOpen);
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') {
                    setOpen(false);
                    btn.focus();
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
