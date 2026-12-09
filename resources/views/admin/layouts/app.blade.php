<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Dashboard') | MBAUNIFORM Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..800;1,9..40,400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin-mba.css') }}?v={{ filemtime(public_path('assets/css/admin-mba.css')) }}">
    @stack('styles')
</head>
<body class="adm-body">
<div class="adm-shell">
    <div id="adm-backdrop" class="adm-backdrop" hidden></div>

    <aside id="adm-sidebar" class="adm-sidebar" aria-label="Menu navigasi admin">
        <div class="adm-sidebar-head">
            <a href="{{ route('admin.dashboard') }}" class="adm-brand">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect width="24" height="24" rx="6" fill="#141414"/>
                    <path d="M6.5 16.5V7.5L12 13L17.5 7.5V16.5" stroke="#ffffff" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>
                    MBAUNIFORM
                    <span class="adm-brand-sub">Admin Studio</span>
                </span>
            </a>
            <button type="button" id="adm-sidebar-close" class="adm-sidebar-close" aria-label="Tutup menu">&times;</button>
        </div>

        <nav class="adm-nav">
            <p class="adm-nav-group">Ringkasan</p>
            <a href="{{ route('admin.dashboard') }}" class="adm-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                <span class="adm-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="9" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="5" rx="1.5"/>
                        <rect x="14" y="12" width="7" height="9" rx="1.5"/>
                        <rect x="3" y="16" width="7" height="5" rx="1.5"/>
                    </svg>
                    <span>Dashboard</span>
                </span>
            </a>

            <p class="adm-nav-group">Transaksi</p>
            <a href="{{ route('admin.orders.index') }}" class="adm-nav-link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}" @if(request()->routeIs('admin.orders.*')) aria-current="page" @endif>
                <span class="adm-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                    <span>Pesanan</span>
                </span>
            </a>
            <a href="{{ route('admin.payments.index') }}" class="adm-nav-link {{ request()->routeIs('admin.payments.*') ? 'is-active' : '' }}" @if(request()->routeIs('admin.payments.*')) aria-current="page" @endif>
                <span class="adm-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="5" width="20" height="14" rx="2"/>
                        <line x1="2" y1="10" x2="22" y2="10"/>
                    </svg>
                    <span>Riwayat Pembayaran</span>
                </span>
                @if(($pendingPaymentsCount ?? 0) > 0)
                    <span class="adm-nav-count">{{ $pendingPaymentsCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.custom-orders.index') }}" class="adm-nav-link {{ request()->routeIs('admin.custom-orders.*') ? 'is-active' : '' }}" @if(request()->routeIs('admin.custom-orders.*')) aria-current="page" @endif>
                <span class="adm-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 20h9"/>
                        <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z"/>
                    </svg>
                    <span>Custom Order</span>
                </span>
            </a>

            <p class="adm-nav-group">Katalog</p>
            <a href="{{ route('admin.products.index') }}" class="adm-nav-link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}" @if(request()->routeIs('admin.products.*')) aria-current="page" @endif>
                <span class="adm-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/>
                    </svg>
                    <span>Produk</span>
                </span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="adm-nav-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}" @if(request()->routeIs('admin.categories.*')) aria-current="page" @endif>
                <span class="adm-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                        <line x1="7" y1="7" x2="7.01" y2="7"/>
                    </svg>
                    <span>Kategori</span>
                </span>
            </a>

            <p class="adm-nav-group">Pengaturan</p>
            <a href="{{ route('admin.bank-accounts.index') }}" class="adm-nav-link {{ request()->routeIs('admin.bank-accounts.*') ? 'is-active' : '' }}" @if(request()->routeIs('admin.bank-accounts.*')) aria-current="page" @endif>
                <span class="adm-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 21h18"/>
                        <path d="M5 21V10"/>
                        <path d="M19 21V10"/>
                        <path d="M9 21V10"/>
                        <path d="M15 21V10"/>
                        <path d="M2 10l10-7 10 7"/>
                    </svg>
                    <span>Rekening &amp; QRIS</span>
                </span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="adm-nav-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}" @if(request()->routeIs('admin.settings.*')) aria-current="page" @endif>
                <span class="adm-nav-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                    <span>Pengaturan Situs</span>
                </span>
            </a>
        </nav>

        <div class="adm-sidebar-foot">
            <div class="adm-user-box">
                <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                <span>{{ auth()->user()->email ?? '' }}</span>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="adm-btn adm-btn--outline adm-btn--block">
                    <x-admin-icon name="logout" />
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="adm-main-col">
        <header class="adm-topbar">
            <div class="adm-topbar-left">
                <button type="button" id="adm-menu-btn" class="adm-menu-btn" aria-expanded="false" aria-controls="adm-sidebar">
                    Menu
                </button>
                <h1 class="adm-topbar-title">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="adm-topbar-actions">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="adm-btn adm-btn--outline adm-btn--sm" aria-label="Lihat Toko">
                    <x-admin-icon name="external" />
                    <span><span class="adm-hide-xs">Lihat </span>Toko</span>
                </a>
            </div>
        </header>

        <main class="adm-content">
            @if(session('success'))
                <div class="adm-alert adm-alert--success" role="status">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="adm-alert adm-alert--error" role="alert">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="adm-alert adm-alert--error" role="alert">
                    <strong>Periksa kembali data yang dimasukkan:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<div id="adm-confirm-modal" class="adm-modal" role="dialog" aria-modal="true" aria-labelledby="adm-confirm-title" aria-describedby="adm-confirm-msg" hidden>
    <div class="adm-modal-backdrop" data-confirm-close></div>
    <div id="adm-confirm-panel" class="adm-modal-panel" role="document">
        <div class="adm-modal-head">
            <h2 id="adm-confirm-title" class="adm-modal-title">Konfirmasi</h2>
            <button type="button" id="adm-confirm-close" class="adm-modal-close" data-confirm-close aria-label="Tutup dialog">&times;</button>
        </div>
        <p id="adm-confirm-msg" class="adm-modal-msg"></p>
        <div class="adm-modal-actions">
            <button type="button" id="adm-confirm-cancel" class="adm-btn adm-btn--outline" data-confirm-close>Batal</button>
            <button type="button" id="adm-confirm-ok" class="adm-btn">Lanjutkan</button>
        </div>
    </div>
</div>

<script>
    (function () {
        const sidebar = document.getElementById('adm-sidebar');
        const backdrop = document.getElementById('adm-backdrop');
        const openBtn = document.getElementById('adm-menu-btn');
        const closeBtn = document.getElementById('adm-sidebar-close');
        if (!sidebar || !backdrop || !openBtn) return;

        const desktopMq = window.matchMedia('(min-width: 1024px)');

        function setOpen(open) {
            sidebar.classList.toggle('is-open', open);
            backdrop.hidden = !open;
            openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.style.overflow = open && !desktopMq.matches ? 'hidden' : '';
        }

        openBtn.addEventListener('click', function () {
            setOpen(!sidebar.classList.contains('is-open'));
        });
        if (closeBtn) closeBtn.addEventListener('click', function () { setOpen(false); });
        backdrop.addEventListener('click', function () { setOpen(false); });
        desktopMq.addEventListener('change', function (e) {
            if (e.matches) {
                setOpen(false);
            }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
                setOpen(false);
                openBtn.focus();
            }
        });
    })();

    (function () {
        const modal = document.getElementById('adm-confirm-modal');
        const panel = document.getElementById('adm-confirm-panel');
        const titleEl = document.getElementById('adm-confirm-title');
        const msgEl = document.getElementById('adm-confirm-msg');
        const okBtn = document.getElementById('adm-confirm-ok');
        const cancelBtn = document.getElementById('adm-confirm-cancel');
        const closeBtn = document.getElementById('adm-confirm-close');
        if (!modal || !panel || !titleEl || !msgEl || !okBtn || !cancelBtn) return;

        let pendingForm = null;
        let lastTrigger = null;

        function closeModal(restoreFocus) {
            if (modal.hidden) return;
            modal.hidden = true;
            document.body.style.overflow = '';
            pendingForm = null;
            if (restoreFocus && lastTrigger && typeof lastTrigger.focus === 'function') {
                lastTrigger.focus();
            }
            lastTrigger = null;
        }

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) return;
            e.preventDefault();

            pendingForm = form;
            lastTrigger = document.activeElement;

            const tone = form.dataset.confirmTone || 'danger';
            titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi';
            msgEl.textContent = form.dataset.confirm || 'Lanjutkan tindakan ini?';
            okBtn.textContent = form.dataset.confirmCta || 'Lanjutkan';

            panel.classList.remove('is-danger', 'is-success');
            okBtn.classList.remove('adm-btn--danger-solid', 'adm-btn--success');
            if (tone === 'danger') {
                panel.classList.add('is-danger');
                okBtn.classList.add('adm-btn--danger-solid');
            } else if (tone === 'success') {
                panel.classList.add('is-success');
                okBtn.classList.add('adm-btn--success');
            }

            modal.hidden = false;
            document.body.style.overflow = 'hidden';
            cancelBtn.focus();
        });

        okBtn.addEventListener('click', function () {
            const formToSubmit = pendingForm;
            closeModal(false);
            if (formToSubmit) {
                HTMLFormElement.prototype.submit.call(formToSubmit);
            }
        });

        modal.querySelectorAll('[data-confirm-close]').forEach(function (el) {
            el.addEventListener('click', function () {
                closeModal(true);
            });
        });

        document.addEventListener('keydown', function (e) {
            if (modal.hidden) return;
            if (e.key === 'Escape') {
                e.preventDefault();
                closeModal(true);
                return;
            }
            if (e.key === 'Tab') {
                const focusables = [closeBtn, cancelBtn, okBtn].filter(Boolean);
                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        });
    })();
</script>
@stack('scripts')
</body>
</html>
