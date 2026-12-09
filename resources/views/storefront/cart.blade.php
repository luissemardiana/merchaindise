@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<main class="tw-page-wrap">
    <a href="{{ route('shop') }}" class="tw-back-link">&larr; Lanjut Belanja</a>

    <section class="tw-page-banner tw-reveal" aria-labelledby="cart-title">
        <h1 id="cart-title">Keranjang <span class="tw-accent-text">Belanja</span></h1>
        <p>Periksa kembali ukuran, varian, dan jumlah pesananmu sebelum checkout.</p>
    </section>

    @if(empty($cart))
        <div class="tw-empty-state" style="background:#ffffff;border:1px solid var(--tw-border);border-radius:20px;">
            <p>Keranjangmu masih kosong.</p>
            <a href="{{ route('shop') }}" class="tw-btn-dark">Lihat Koleksi</a>
        </div>
    @else
        <form id="cart-form" action="{{ route('cart.update') }}" method="POST" class="tw-cart-card">
            @csrf
            <div class="tw-cart-list">
                @foreach($cart as $key => $item)
                    @php
                        $thumb = $item['image'] ?: match ($item['slug'] ?? '') {
                            'varsity-triwear-26' => asset('assets/images/hmp-ugm-work-jacket.png'),
                            'batik-akademia' => asset('assets/images/batik-couple.png'),
                            'identity-heavy-tee' => asset('assets/images/kaos-mba-studio.jpg'),
                            'baju-korsa' => asset('assets/images/baju-korsa-studio.jpg'),
                            default => asset('assets/images/custom-apparel.png'),
                        };
                    @endphp
                    <div class="tw-cart-item" data-cart-item>
                        <div class="tw-cart-item-info">
                            <img src="{{ $thumb }}" alt="{{ $item['name'] }}" class="tw-cart-thumb" width="72" height="84">
                            <div>
                                <h2>{{ $item['name'] }}</h2>
                                <p class="tw-cart-item-meta">
                                    Ukuran: {{ $item['size_name'] }}
                                    @if(!empty($item['variant'])) &middot; {{ $item['variant'] }} @endif
                                    @if(!empty($item['motif'])) &middot; {{ $item['motif'] }} @endif
                                </p>
                                <p class="tw-cart-item-price">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <div class="tw-cart-item-actions">
                            <label for="qty-{{ $key }}" class="sr-only">Jumlah {{ $item['name'] }}</label>
                            <div class="tw-qty-stepper" data-qty-stepper>
                                <button type="button" class="tw-qty-step-btn" data-qty-dec aria-label="Kurangi jumlah {{ $item['name'] }}">&minus;</button>
                                <input
                                    id="qty-{{ $key }}"
                                    type="number"
                                    name="quantities[{{ $key }}]"
                                    value="{{ $item['quantity'] }}"
                                    min="0"
                                    max="100"
                                    class="tw-qty-step-input"
                                    data-qty-input
                                >
                                <button type="button" class="tw-qty-step-btn" data-qty-inc aria-label="Tambah jumlah {{ $item['name'] }}">+</button>
                            </div>
                            <button type="submit" formaction="{{ route('cart.remove', $key) }}" class="tw-remove-btn">
                                Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="tw-cart-footer">
                <div class="tw-cart-total">
                    Total: <strong id="cart-total-amount">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
                <div class="tw-cart-btns">
                    <a href="{{ route('checkout') }}" id="cart-checkout-btn" class="tw-btn-dark">Checkout</a>
                </div>
            </div>
        </form>
    @endif

    @if(!empty($lastOrder))
        @php
            $lastPayLabel = match ($lastOrder->payment_status) {
                'waiting_payment' => 'Menunggu Pembayaran',
                'waiting_verification' => 'Menunggu Verifikasi Admin',
                'approved' => 'Pembayaran Disetujui',
                'rejected' => 'Ditolak (Perlu Upload Ulang)',
                default => $lastOrder->payment_status,
            };
        @endphp
        <section class="tw-cart-card" style="margin-top:20px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;" aria-label="Pesanan Terakhir">
            <div>
                <p class="tw-eyebrow-label">
                    Pesanan Terakhir
                </p>
                <p style="font-size:1rem;font-weight:700;color:var(--tw-ink);margin:0 0 2px;">
                    {{ $lastOrder->order_number }}
                </p>
                <p style="font-size:0.875rem;color:var(--tw-muted);margin:0;">
                    Status: <strong style="color:var(--tw-ink);">{{ $lastPayLabel }}</strong> &middot; Rp {{ number_format((float) $lastOrder->total, 0, ',', '.') }}
                </p>
            </div>
            <a href="{{ $lastOrder->whatsappUrl($whatsappNumber) }}" target="_blank" rel="noopener" class="tw-btn-outline">
                Lanjutkan ke WhatsApp
            </a>
        </section>
    @endif
</main>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('cart-form');
        const totalEl = document.getElementById('cart-total-amount');
        const countEl = document.getElementById('cart-count');
        const checkoutBtn = document.getElementById('cart-checkout-btn');
        if (!form) return;

        let debounceTimer = null;
        let inFlightSync = null;
        let isDirty = false;

        async function syncCart() {
            if (debounceTimer) {
                clearTimeout(debounceTimer);
                debounceTimer = null;
            }
            isDirty = false;

            const syncPromise = fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            })
                .then(function (res) {
                    if (!res.ok) throw new Error('Sync failed');
                    return res.json();
                })
                .then(function (data) {
                    if (data.empty) {
                        window.location.reload();
                        return;
                    }
                    if (totalEl && data.total_formatted) {
                        totalEl.textContent = data.total_formatted;
                    }
                    if (countEl && typeof data.count !== 'undefined') {
                        countEl.textContent = data.count;
                    }
                    form.querySelectorAll('[data-cart-item]').forEach(function (row) {
                        const input = row.querySelector('[data-qty-input]');
                        if (input && parseInt(input.value, 10) <= 0) {
                            row.remove();
                        }
                    });
                })
                .catch(function () {
                    // Fallback: submit normally if AJAX fails.
                    form.submit();
                })
                .finally(function () {
                    if (inFlightSync === syncPromise) {
                        inFlightSync = null;
                    }
                });

            inFlightSync = syncPromise;
            return syncPromise;
        }

        function scheduleSync() {
            isDirty = true;
            if (debounceTimer) clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                syncCart();
            }, 180);
        }

        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', async function (e) {
                if (isDirty || inFlightSync) {
                    e.preventDefault();
                    if (isDirty) {
                        await syncCart();
                    } else if (inFlightSync) {
                        await inFlightSync;
                    }
                    window.location.href = checkoutBtn.href;
                }
            });
        }

        document.querySelectorAll('[data-qty-stepper]').forEach(function (stepper) {
            const input = stepper.querySelector('[data-qty-input]');
            const dec = stepper.querySelector('[data-qty-dec]');
            const inc = stepper.querySelector('[data-qty-inc]');
            if (!input || !dec || !inc) return;

            const min = parseInt(input.min || '0', 10);
            const max = parseInt(input.max || '100', 10);

            function setQty(val) {
                const parsed = parseInt(val, 10);
                const next = Number.isNaN(parsed) ? min : Math.max(min, Math.min(max, parsed));
                if (String(next) !== String(input.value)) {
                    input.value = next;
                }
                scheduleSync();
            }

            dec.addEventListener('click', function () {
                setQty((parseInt(input.value, 10) || 0) - 1);
            });

            inc.addEventListener('click', function () {
                setQty((parseInt(input.value, 10) || 0) + 1);
            });

            input.addEventListener('change', function () {
                setQty(input.value);
            });
        });
    })();
</script>
@endpush
