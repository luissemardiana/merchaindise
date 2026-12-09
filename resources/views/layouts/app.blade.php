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
    <link rel="stylesheet" href="{{ asset('assets/css/triwear-landing.css') }}?v={{ filemtime(public_path('assets/css/triwear-landing.css')) }}">
    @stack('styles')
</head>
<body class="tw-body @if(request()->routeIs('home')) tw-home-canvas @endif">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    @php
        $cartCount = collect(session('cart', []))->sum('quantity');
        $footerWa = \App\Models\SiteSetting::getValue('whatsapp_number', '6285600604388');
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
                <a class="tw-nav-home" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                <a class="tw-nav-shop" href="{{ route('shop') }}" @if(request()->routeIs('shop', 'product')) aria-current="page" @endif>Koleksi</a>
                @if(Route::has('custom.order'))
                    <a class="tw-nav-custom" href="{{ route('custom.order') }}" @if(request()->routeIs('custom.order')) aria-current="page" @endif>Custom</a>
                @endif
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
                <button type="button" class="tw-menu-toggle" id="mobile-menu-btn" aria-expanded="false" aria-controls="mobile-drawer" aria-label="Buka menu navigasi">
                    <span class="tw-menu-icon" aria-hidden="true">
                        <span></span>
                        <span></span>
                    </span>
                    <span class="tw-menu-label" data-menu-label>Menu</span>
                </button>
            </div>
        </div>

        <div class="tw-mobile-drawer" id="mobile-drawer" hidden>
            <nav class="tw-mobile-nav" aria-label="Navigasi mobile">
                <a class="tw-mobile-nav-link tw-nav-home" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>
                    <span class="tw-mobile-nav-left">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 10.5L12 3l9 7.5"/>
                            <path d="M5 9.5V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5"/>
                        </svg>
                        <span>Beranda</span>
                    </span>
                    <svg class="tw-mobile-nav-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </a>
                <a class="tw-mobile-nav-link tw-nav-shop" href="{{ route('shop') }}" @if(request()->routeIs('shop', 'product')) aria-current="page" @endif>
                    <span class="tw-mobile-nav-left">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                        </svg>
                        <span>Koleksi</span>
                    </span>
                    <svg class="tw-mobile-nav-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </a>
                @if(Route::has('custom.order'))
                    <a class="tw-mobile-nav-link tw-nav-custom" href="{{ route('custom.order') }}" @if(request()->routeIs('custom.order')) aria-current="page" @endif>
                        <span class="tw-mobile-nav-left">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 20h9"/>
                                <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z"/>
                            </svg>
                            <span>Custom</span>
                        </span>
                        <svg class="tw-mobile-nav-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </a>
                @endif
            </nav>
        </div>
    </header>
    <div class="tw-mobile-backdrop" id="mobile-backdrop" hidden></div>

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

    <footer class="tw-footer">
        <div class="tw-container tw-footer-inner">
            <div>
                <div class="tw-footer-brand">MBAUNIFORM</div>
                <p class="tw-footer-tagline">
                    {{ Route::has('custom.order') ? 'Jaket kampus, batik angkatan, dan custom model semua baju.' : 'Jaket MBA, kemeja korsa, batik angkatan, dan kaos MBA resmi.' }}
                </p>
            </div>
            <nav class="tw-footer-links" aria-label="Tautan footer">
                <a href="{{ route('shop') }}">Koleksi</a>
                @if(Route::has('custom.order'))
                    <a href="{{ route('custom.order') }}">Custom</a>
                @endif
                <a href="{{ route('cart') }}">Keranjang</a>
                <a href="https://wa.me/{{ rawurlencode($footerWa) }}" target="_blank" rel="noopener">WhatsApp Admin</a>
            </nav>
        </div>
    </footer>

    <script>
        (function () {
            const btn = document.getElementById('mobile-menu-btn');
            const drawer = document.getElementById('mobile-drawer');
            const backdrop = document.getElementById('mobile-backdrop');
            const label = btn ? btn.querySelector('[data-menu-label]') : null;
            if (!btn || !drawer) return;

            function setOpen(open) {
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                btn.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
                if (label) label.textContent = open ? 'Tutup' : 'Menu';

                if (open) {
                    drawer.hidden = false;
                    if (backdrop) backdrop.hidden = false;
                    requestAnimationFrame(function () {
                        drawer.classList.add('is-open');
                        if (backdrop) backdrop.classList.add('is-open');
                    });
                } else {
                    drawer.classList.remove('is-open');
                    if (backdrop) backdrop.classList.remove('is-open');
                    window.setTimeout(function () {
                        if (btn.getAttribute('aria-expanded') === 'false') {
                            drawer.hidden = true;
                            if (backdrop) backdrop.hidden = true;
                        }
                    }, 180);
                }
            }

            btn.addEventListener('click', function () {
                const isOpen = btn.getAttribute('aria-expanded') === 'true';
                setOpen(!isOpen);
            });

            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    setOpen(false);
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') {
                    setOpen(false);
                    btn.focus();
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 780 && btn.getAttribute('aria-expanded') === 'true') {
                    setOpen(false);
                }
            });
        })();

        (function () {
            document.querySelectorAll('[data-swipe-carousel]').forEach(function (carousel) {
                const track = carousel.querySelector('[data-swipe-track]');
                const slides = Array.from(carousel.querySelectorAll('[data-swipe-slide]'));
                if (!track || slides.length <= 1) return;

                const prevBtn = carousel.querySelector('[data-swipe-prev]');
                const nextBtn = carousel.querySelector('[data-swipe-next]');
                const dots = Array.from(carousel.querySelectorAll('[data-swipe-dot]'));
                let currentIndex = 0;
                let scrollTicking = false;
                let suppressClickUntil = 0;

                track.classList.add('is-swipeable');

                function updateUi(idx, emit) {
                    const normalized = ((idx % slides.length) + slides.length) % slides.length;
                    const changed = normalized !== currentIndex;
                    currentIndex = normalized;
                    dots.forEach(function (dot, dIdx) {
                        const active = dIdx === currentIndex;
                        dot.classList.toggle('is-active', active);
                        dot.setAttribute('aria-pressed', active ? 'true' : 'false');
                    });
                    if (emit && changed) {
                        carousel.dispatchEvent(new CustomEvent('tw:slidechange', { detail: { index: currentIndex } }));
                    }
                }

                function goTo(idx, smooth) {
                    const normalized = ((idx % slides.length) + slides.length) % slides.length;
                    const slideWidth = track.clientWidth || 1;
                    track.scrollTo({
                        left: normalized * slideWidth,
                        behavior: smooth === false ? 'auto' : 'smooth',
                    });
                    updateUi(normalized, true);
                }

                carousel._goToSlide = goTo;
                carousel._getSlideIndex = function () { return currentIndex; };

                track.addEventListener('scroll', function () {
                    if (scrollTicking) return;
                    scrollTicking = true;
                    window.requestAnimationFrame(function () {
                        scrollTicking = false;
                        const slideWidth = track.clientWidth;
                        if (!slideWidth) return;
                        const nearest = Math.round(track.scrollLeft / slideWidth);
                        updateUi(nearest, true);
                    });
                }, { passive: true });

                if (prevBtn) {
                    prevBtn.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        goTo(currentIndex - 1);
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        goTo(currentIndex + 1);
                    });
                }

                dots.forEach(function (dot, dIdx) {
                    dot.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        goTo(dIdx);
                    });
                });

                track.addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowRight') {
                        e.preventDefault();
                        goTo(currentIndex + 1);
                    } else if (e.key === 'ArrowLeft') {
                        e.preventDefault();
                        goTo(currentIndex - 1);
                    }
                });

                // Smooth mouse drag support on desktop
                let isPointerDown = false;
                let startX = 0;
                let startScrollLeft = 0;
                let dragged = false;

                track.addEventListener('pointerdown', function (e) {
                    if (e.pointerType !== 'mouse' || e.button !== 0) return;
                    isPointerDown = true;
                    dragged = false;
                    startX = e.clientX;
                    startScrollLeft = track.scrollLeft;
                    track.classList.add('is-dragging');
                    try { track.setPointerCapture(e.pointerId); } catch (err) {}
                });

                track.addEventListener('pointermove', function (e) {
                    if (!isPointerDown) return;
                    const deltaX = e.clientX - startX;
                    if (Math.abs(deltaX) > 6) {
                        dragged = true;
                    }
                    track.scrollLeft = startScrollLeft - deltaX;
                });

                function endMouseDrag(e) {
                    if (!isPointerDown) return;
                    isPointerDown = false;
                    track.classList.remove('is-dragging');
                    try { track.releasePointerCapture(e.pointerId); } catch (err) {}

                    const deltaX = e.clientX - startX;
                    if (dragged) {
                        suppressClickUntil = Date.now() + 260;
                        if (Math.abs(deltaX) > 36) {
                            goTo(currentIndex + (deltaX < 0 ? 1 : -1));
                        } else {
                            goTo(currentIndex);
                        }
                    }
                }

                track.addEventListener('pointerup', endMouseDrag);
                track.addEventListener('pointercancel', endMouseDrag);

                carousel.addEventListener('click', function (e) {
                    if (Date.now() < suppressClickUntil) {
                        e.preventDefault();
                        e.stopPropagation();
                    }
                }, true);
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
