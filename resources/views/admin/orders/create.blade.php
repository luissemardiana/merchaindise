@extends('admin.layouts.app')

@section('title', 'Tambah Pesanan Manual')

@section('content')
@php
    $selectedUniversity = old('university', \App\Models\Order::DEFAULT_UNIVERSITY);
    $selectedFaculty = old('faculty', \App\Models\Order::DEFAULT_FACULTY);
    $selectedShipping = old('shipping_option', \App\Models\Order::SHIPPING_PICKUP_MM_UGM);
    $isUniversityOther = $selectedUniversity === '__other__';
    $isFacultyOther = $selectedFaculty === '__other__';
    $isDelivery = $selectedShipping === \App\Models\Order::SHIPPING_DELIVERY;

    $defaultProduct = $products->first();
    $oldItems = old('items');
    if (! is_array($oldItems) || count($oldItems) === 0) {
        $oldItems = [[
            'product_id' => $defaultProduct?->id ?? '',
            'size_code' => $sizes->first()?->code ?? 'L',
            'variant' => '',
            'motif' => '',
            'quantity' => 1,
            'unit_price' => $defaultProduct ? (int) $defaultProduct->price : 0,
        ]];
    }
@endphp

<div class="adm-page-head">
    <div>
        <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn--outline adm-btn--sm" style="margin-bottom:10px;">
            <x-admin-icon name="arrow-left" />
            <span>Kembali ke Pesanan</span>
        </a>
        <h2>Tambah Pesanan Manual</h2>
        <p>Catat pesanan secara manual jika pembeli memesan langsung melalui WhatsApp atau terjadi kendala pada checkout web.</p>
    </div>
</div>

<form action="{{ route('admin.orders.store') }}" method="POST" class="adm-form-stack" id="manual-order-form">
    @csrf

    <section class="adm-card">
        <div class="adm-card-head">
            <h3>Data Pembeli &amp; Pengiriman</h3>
        </div>

        <div class="adm-form-grid adm-form-grid--2">
            <div class="adm-field">
                <label for="full_name" class="adm-label">Nama Lengkap</label>
                <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" required maxlength="150" placeholder="Nama lengkap pembeli" class="adm-input">
            </div>

            <div class="adm-field">
                <label for="whatsapp" class="adm-label">No. WhatsApp</label>
                <input id="whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp') }}" required maxlength="30" placeholder="08xxxxxxxxxx" class="adm-input">
            </div>

            <div class="adm-field">
                <label for="university" class="adm-label">Universitas</label>
                <select id="university" name="university" class="adm-select" required>
                    <option value="{{ \App\Models\Order::DEFAULT_UNIVERSITY }}" @selected($selectedUniversity === \App\Models\Order::DEFAULT_UNIVERSITY)>
                        {{ \App\Models\Order::DEFAULT_UNIVERSITY }}
                    </option>
                    <option value="__other__" @selected($isUniversityOther)>Lainnya (isi manual)</option>
                </select>
            </div>

            <div class="adm-field" id="university-other-wrap" @if(!$isUniversityOther) hidden @endif>
                <label for="university_other" class="adm-label">Nama Universitas</label>
                <input id="university_other" type="text" name="university_other" value="{{ old('university_other') }}" maxlength="160" placeholder="Tulis nama universitas" class="adm-input" @if($isUniversityOther) required @endif>
            </div>

            <div class="adm-field">
                <label for="faculty" class="adm-label">Fakultas</label>
                <select id="faculty" name="faculty" class="adm-select" required>
                    <option value="{{ \App\Models\Order::DEFAULT_FACULTY }}" @selected($selectedFaculty === \App\Models\Order::DEFAULT_FACULTY)>
                        {{ \App\Models\Order::DEFAULT_FACULTY }}
                    </option>
                    <option value="__other__" @selected($isFacultyOther)>Lainnya (isi manual)</option>
                </select>
            </div>

            <div class="adm-field" id="faculty-other-wrap" @if(!$isFacultyOther) hidden @endif>
                <label for="faculty_other" class="adm-label">Nama Fakultas</label>
                <input id="faculty_other" type="text" name="faculty_other" value="{{ old('faculty_other') }}" maxlength="160" placeholder="Tulis nama fakultas" class="adm-input" @if($isFacultyOther) required @endif>
            </div>

            <div class="adm-field">
                <label for="study_program" class="adm-label">Program Studi</label>
                <input id="study_program" type="text" name="study_program" value="{{ old('study_program') }}" required maxlength="120" placeholder="Contoh: MBA 86" class="adm-input">
            </div>

            <div class="adm-field">
                <label for="shipping_option" class="adm-label">Opsi Pengiriman</label>
                <select id="shipping_option" name="shipping_option" class="adm-select" required>
                    <option value="{{ \App\Models\Order::SHIPPING_PICKUP_MM_UGM }}" @selected(!$isDelivery)>Diambil sendiri di MM UGM</option>
                    <option value="{{ \App\Models\Order::SHIPPING_DELIVERY }}" @selected($isDelivery)>Dikirim ke alamat rumah / kantor</option>
                </select>
            </div>

            <div class="adm-field adm-col-full" id="address-wrap" @if(!$isDelivery) hidden @endif>
                <label for="address" class="adm-label">Alamat Pengiriman Lengkap</label>
                <textarea id="address" name="address" rows="2" placeholder="Nama jalan, nomor rumah/kantor, kecamatan, kota, kode pos" class="adm-textarea" @if($isDelivery) required @endif>{{ old('address') }}</textarea>
            </div>
        </div>
    </section>

    <section class="adm-card">
        <div class="adm-card-head">
            <h3>Item Pesanan</h3>
            <button type="button" class="adm-btn adm-btn--outline adm-btn--sm" id="add-order-item-btn">
                <x-admin-icon name="plus" />
                <span>Tambah Item</span>
            </button>
        </div>

        <div id="order-items-list" class="adm-repeater-list">
            @foreach($oldItems as $idx => $itemRow)
                <div class="adm-repeater-card--chart" data-order-item>
                    <div class="adm-order-item-top">
                        <div class="adm-field">
                            <label class="adm-label">Produk</label>
                            <select name="items[{{ $idx }}][product_id]" class="adm-select" data-item-product required>
                                @foreach($products as $p)
                                    <option
                                        value="{{ $p->id }}"
                                        data-price="{{ (int) $p->price }}"
                                        data-variants="{{ $p->variants->pluck('variant_name')->implode(', ') }}"
                                        data-motifs="{{ $p->motifs->pluck('name')->implode(', ') }}"
                                        @selected((string) ($itemRow['product_id'] ?? '') === (string) $p->id)
                                    >
                                        {{ $p->name }} (Rp {{ number_format((float) $p->price, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="adm-field">
                            <label class="adm-label">Ukuran</label>
                            <select name="items[{{ $idx }}][size_code]" class="adm-select" required>
                                @foreach($sizes as $sz)
                                    <option value="{{ $sz->code }}" @selected(($itemRow['size_code'] ?? '') === $sz->code)>{{ $sz->display_name }}</option>
                                @endforeach
                                <option value="ALL" @selected(($itemRow['size_code'] ?? '') === 'ALL')>All Size</option>
                            </select>
                        </div>

                        <button type="button" class="adm-btn adm-btn--danger adm-btn--sm" data-remove-order-item>
                            <x-admin-icon name="trash" />
                            <span>Hapus</span>
                        </button>
                    </div>

                    <div class="adm-order-item-bottom">
                        <div class="adm-field">
                            <label class="adm-label">Varian (Opsional)</label>
                            <input type="text" name="items[{{ $idx }}][variant]" value="{{ $itemRow['variant'] ?? '' }}" maxlength="100" placeholder="Regular Fit / Lengan Panjang" class="adm-input" data-item-variant>
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Motif (Opsional)</label>
                            <input type="text" name="items[{{ $idx }}][motif]" value="{{ $itemRow['motif'] ?? '' }}" maxlength="100" placeholder="Motif batik (jika ada)" class="adm-input" data-item-motif>
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Qty</label>
                            <input type="number" name="items[{{ $idx }}][quantity]" value="{{ $itemRow['quantity'] ?? 1 }}" min="1" max="500" required class="adm-input" data-item-qty>
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Harga Satuan (Rp)</label>
                            <input type="number" name="items[{{ $idx }}][unit_price]" value="{{ $itemRow['unit_price'] ?? 0 }}" min="0" step="1" inputmode="numeric" required class="adm-input adm-input--amount" data-item-price>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="adm-card">
        <div class="adm-card-head">
            <h3>Biaya Tambahan, Status &amp; Catatan</h3>
        </div>

        <div class="adm-form-grid adm-form-grid--2">
            <div class="adm-field">
                <label for="shipping_cost" class="adm-label">Ongkos Kirim (Rp)</label>
                <input id="shipping_cost" type="number" name="shipping_cost" value="{{ old('shipping_cost', 0) }}" min="0" step="1" inputmode="numeric" class="adm-input adm-input--amount">
            </div>

            <div class="adm-field">
                <label for="admin_fee" class="adm-label">Biaya Admin (Rp)</label>
                <input id="admin_fee" type="number" name="admin_fee" value="{{ old('admin_fee', 0) }}" min="0" step="1" inputmode="numeric" class="adm-input adm-input--amount">
            </div>

            <div class="adm-field">
                <label for="payment_status" class="adm-label">Status Pembayaran</label>
                @php $payStatus = old('payment_status', 'waiting_payment'); @endphp
                <select id="payment_status" name="payment_status" class="adm-select" required>
                    <option value="waiting_payment" @selected($payStatus === 'waiting_payment')>Menunggu Pembayaran</option>
                    <option value="waiting_verification" @selected($payStatus === 'waiting_verification')>Menunggu Verifikasi</option>
                    <option value="approved" @selected($payStatus === 'approved')>Disetujui (Lunas)</option>
                    <option value="rejected" @selected($payStatus === 'rejected')>Ditolak</option>
                </select>
            </div>

            <div class="adm-field">
                <label for="production_status" class="adm-label">Status Produksi</label>
                @php $prodStatus = old('production_status', 'created'); @endphp
                <select id="production_status" name="production_status" class="adm-select" required>
                    <option value="created" @selected($prodStatus === 'created')>Dibuat</option>
                    <option value="processing" @selected($prodStatus === 'processing')>Diproses</option>
                    <option value="completed" @selected($prodStatus === 'completed')>Selesai</option>
                </select>
            </div>

            <div class="adm-field adm-col-full">
                <label for="customer_note" class="adm-label">Catatan Pembeli / Internal</label>
                <textarea id="customer_note" name="customer_note" rows="2" placeholder="Catatan tambahan pesanan" class="adm-textarea">{{ old('customer_note') }}</textarea>
            </div>

            <div class="adm-field adm-col-full">
                <div class="adm-kv" style="padding:14px;border-radius:12px;background:var(--adm-bg);border:1px solid var(--adm-border);">
                    <div class="adm-kv-row">
                        <span>Subtotal Produk</span>
                        <strong id="manual-subtotal" class="adm-num">Rp 0</strong>
                    </div>
                    <div class="adm-kv-row">
                        <span>Ongkos Kirim</span>
                        <strong id="manual-shipping" class="adm-num">Rp 0</strong>
                    </div>
                    <div class="adm-kv-row">
                        <span>Biaya Admin</span>
                        <strong id="manual-admin-fee" class="adm-num">Rp 0</strong>
                    </div>
                    <div class="adm-kv-row" style="padding-top:8px;border-top:1px dashed var(--adm-border);">
                        <span><strong>Total Akhir</strong></span>
                        <strong id="manual-grand-total" class="adm-num" style="font-size:1.05rem;">Rp 0</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="adm-form-actions" style="margin-top:16px;">
            <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn--outline">
                <x-admin-icon name="x" />
                <span>Batal</span>
            </a>
            <button type="submit" class="adm-btn">
                <x-admin-icon name="save" />
                <span>Simpan Pesanan Manual</span>
            </button>
        </div>
    </section>
</form>

<template id="order-item-template">
    <div class="adm-repeater-card--chart" data-order-item>
        <div class="adm-order-item-top">
            <div class="adm-field">
                <label class="adm-label">Produk</label>
                <select name="items[__IDX__][product_id]" class="adm-select" data-item-product required>
                    @foreach($products as $p)
                        <option
                            value="{{ $p->id }}"
                            data-price="{{ (int) $p->price }}"
                            data-variants="{{ $p->variants->pluck('variant_name')->implode(', ') }}"
                            data-motifs="{{ $p->motifs->pluck('name')->implode(', ') }}"
                        >
                            {{ $p->name }} (Rp {{ number_format((float) $p->price, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="adm-field">
                <label class="adm-label">Ukuran</label>
                <select name="items[__IDX__][size_code]" class="adm-select" required>
                    @foreach($sizes as $sz)
                        <option value="{{ $sz->code }}">{{ $sz->display_name }}</option>
                    @endforeach
                    <option value="ALL">All Size</option>
                </select>
            </div>

            <button type="button" class="adm-btn adm-btn--danger adm-btn--sm" data-remove-order-item>
                <x-admin-icon name="trash" />
                <span>Hapus</span>
            </button>
        </div>

        <div class="adm-order-item-bottom">
            <div class="adm-field">
                <label class="adm-label">Varian (Opsional)</label>
                <input type="text" name="items[__IDX__][variant]" maxlength="100" placeholder="Regular Fit / Lengan Panjang" class="adm-input" data-item-variant>
            </div>
            <div class="adm-field">
                <label class="adm-label">Motif (Opsional)</label>
                <input type="text" name="items[__IDX__][motif]" maxlength="100" placeholder="Motif batik (jika ada)" class="adm-input" data-item-motif>
            </div>
            <div class="adm-field">
                <label class="adm-label">Qty</label>
                <input type="number" name="items[__IDX__][quantity]" value="1" min="1" max="500" required class="adm-input" data-item-qty>
            </div>
            <div class="adm-field">
                <label class="adm-label">Harga Satuan (Rp)</label>
                <input type="number" name="items[__IDX__][unit_price]" value="{{ $defaultProduct ? (int) $defaultProduct->price : 0 }}" min="0" step="1" inputmode="numeric" required class="adm-input adm-input--amount" data-item-price>
            </div>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
    (function () {
        const universitySelect = document.getElementById('university');
        const universityOtherWrap = document.getElementById('university-other-wrap');
        const universityOtherInput = document.getElementById('university_other');

        const facultySelect = document.getElementById('faculty');
        const facultyOtherWrap = document.getElementById('faculty-other-wrap');
        const facultyOtherInput = document.getElementById('faculty_other');

        const shippingSelect = document.getElementById('shipping_option');
        const addressWrap = document.getElementById('address-wrap');
        const addressInput = document.getElementById('address');

        const itemsList = document.getElementById('order-items-list');
        const addBtn = document.getElementById('add-order-item-btn');
        const template = document.getElementById('order-item-template');

        const shippingCostInput = document.getElementById('shipping_cost');
        const adminFeeInput = document.getElementById('admin_fee');
        const subtotalEl = document.getElementById('manual-subtotal');
        const shippingEl = document.getElementById('manual-shipping');
        const adminFeeEl = document.getElementById('manual-admin-fee');
        const grandTotalEl = document.getElementById('manual-grand-total');

        let itemIndex = itemsList ? itemsList.querySelectorAll('[data-order-item]').length : 0;

        function fmtRp(amount) {
            return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
        }

        function syncOther(selectEl, wrapEl, inputEl) {
            if (!selectEl || !wrapEl || !inputEl) return;
            const isOther = selectEl.value === '__other__';
            wrapEl.hidden = !isOther;
            inputEl.required = isOther;
            if (!isOther) inputEl.value = '';
        }

        function syncShipping() {
            if (!shippingSelect || !addressWrap || !addressInput) return;
            const isDelivery = shippingSelect.value === 'delivery';
            addressWrap.hidden = !isDelivery;
            addressInput.required = isDelivery;
        }

        function syncProductHints(row, updatePrice) {
            const productSel = row.querySelector('[data-item-product]');
            const priceInput = row.querySelector('[data-item-price]');
            const variantInput = row.querySelector('[data-item-variant]');
            const motifInput = row.querySelector('[data-item-motif]');
            if (!productSel) return;
            const opt = productSel.options[productSel.selectedIndex];
            if (!opt) return;
            if (updatePrice && priceInput) {
                priceInput.value = opt.dataset.price || 0;
            }
            if (variantInput) {
                variantInput.placeholder = opt.dataset.variants ? 'Contoh: ' + opt.dataset.variants : 'Opsional';
            }
            if (motifInput) {
                motifInput.placeholder = opt.dataset.motifs ? 'Contoh: ' + opt.dataset.motifs : 'Opsional';
            }
        }

        function updateTotals() {
            if (!itemsList) return;
            let subtotal = 0;
            itemsList.querySelectorAll('[data-order-item]').forEach(function (row) {
                const qty = Math.max(0, parseInt(row.querySelector('[data-item-qty]')?.value || '0', 10) || 0);
                const price = Math.max(0, parseFloat(row.querySelector('[data-item-price]')?.value || '0') || 0);
                subtotal += qty * price;
            });
            const ship = Math.max(0, parseFloat(shippingCostInput?.value || '0') || 0);
            const fee = Math.max(0, parseFloat(adminFeeInput?.value || '0') || 0);

            if (subtotalEl) subtotalEl.textContent = fmtRp(subtotal);
            if (shippingEl) shippingEl.textContent = fmtRp(ship);
            if (adminFeeEl) adminFeeEl.textContent = fmtRp(fee);
            if (grandTotalEl) grandTotalEl.textContent = fmtRp(subtotal + ship + fee);
        }

        function bindRow(row, initPrice) {
            const productSel = row.querySelector('[data-item-product]');
            const qtyInput = row.querySelector('[data-item-qty]');
            const priceInput = row.querySelector('[data-item-price]');
            const removeBtn = row.querySelector('[data-remove-order-item]');

            syncProductHints(row, initPrice);

            if (productSel) {
                productSel.addEventListener('change', function () {
                    syncProductHints(row, true);
                    updateTotals();
                });
            }
            if (qtyInput) qtyInput.addEventListener('input', updateTotals);
            if (priceInput) priceInput.addEventListener('input', updateTotals);
            if (removeBtn) {
                removeBtn.addEventListener('click', function () {
                    if (itemsList.querySelectorAll('[data-order-item]').length <= 1) return;
                    row.remove();
                    updateTotals();
                });
            }
        }

        if (itemsList) {
            itemsList.querySelectorAll('[data-order-item]').forEach(function (row) {
                bindRow(row, false);
            });
        }

        if (addBtn && template && itemsList) {
            addBtn.addEventListener('click', function () {
                const html = template.innerHTML.replace(/__IDX__/g, String(itemIndex++));
                const holder = document.createElement('div');
                holder.innerHTML = html.trim();
                const row = holder.firstElementChild;
                if (!row) return;
                itemsList.appendChild(row);
                bindRow(row, true);
                updateTotals();
            });
        }

        if (universitySelect) {
            universitySelect.addEventListener('change', function () {
                syncOther(universitySelect, universityOtherWrap, universityOtherInput);
            });
        }
        if (facultySelect) {
            facultySelect.addEventListener('change', function () {
                syncOther(facultySelect, facultyOtherWrap, facultyOtherInput);
            });
        }
        if (shippingSelect) {
            shippingSelect.addEventListener('change', syncShipping);
        }
        if (shippingCostInput) shippingCostInput.addEventListener('input', updateTotals);
        if (adminFeeInput) adminFeeInput.addEventListener('input', updateTotals);

        syncShipping();
        updateTotals();
    })();
</script>
@endpush
