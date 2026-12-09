@extends('admin.layouts.app')

@section('title', $product->exists ? 'Edit Produk: ' . $product->name : 'Tambah Produk')

@section('content')
@php
    $isEdit = $product->exists;
    $formAction = $isEdit ? route('admin.products.update', $product) : route('admin.products.store');
    $currentVariants = old('variants', $isEdit ? $product->variants->map(fn ($v) => [
        'variant_type' => $v->variant_type,
        'variant_name' => $v->variant_name,
        'stock' => $v->stock,
        'extra_price' => (int) $v->extra_price,
    ])->all() : []);
    $currentMotifs = old('motifs', $isEdit ? $product->motifs->map(fn ($m) => [
        'name' => $m->name,
        'stock' => $m->stock,
    ])->all() : []);
    $currentCharts = old('size_charts', $isEdit ? $product->sizeCharts->map(fn ($c) => [
        'cutting' => $c->cutting,
        'label' => $c->label,
        'length_cm' => $c->length_cm !== null ? rtrim(rtrim(number_format((float) $c->length_cm, 1, '.', ''), '0'), '.') : '',
        'width_cm' => $c->width_cm !== null ? rtrim(rtrim(number_format((float) $c->width_cm, 1, '.', ''), '0'), '.') : '',
        'shoulder_cm' => $c->shoulder_cm !== null ? rtrim(rtrim(number_format((float) $c->shoulder_cm, 1, '.', ''), '0'), '.') : '',
        'sleeve_cm' => $c->sleeve_cm !== null ? rtrim(rtrim(number_format((float) $c->sleeve_cm, 1, '.', ''), '0'), '.') : '',
        'notes' => $c->notes,
        'sort_order' => $c->sort_order,
    ])->all() : []);
    $checkedSizeIds = old('size_ids', $selectedSizeIds);
@endphp

<div class="adm-page-head">
    <div>
        <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn--outline adm-btn--sm" style="margin-bottom:10px;">
            <x-admin-icon name="arrow-left" />
            <span>Kembali ke Produk</span>
        </a>
        <h2>{{ $isEdit ? 'Edit Produk' : 'Tambah Produk Baru' }}</h2>
        <p>{{ $isEdit ? 'Perbarui detail, foto, varian, dan tabel panduan ukuran produk.' : 'Lengkapi informasi produk baru untuk ditampilkan di toko.' }}</p>
    </div>
    @if($isEdit)
        <a href="{{ route('product', $product->slug) }}" target="_blank" rel="noopener" class="adm-btn adm-btn--outline">
            <x-admin-icon name="external" />
            <span>Lihat di Toko</span>
        </a>
    @endif
</div>

<form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="adm-col-stack">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <section class="adm-card">
        <div class="adm-card-head">
            <h3>Informasi Produk</h3>
        </div>

        <div class="adm-form-grid adm-form-grid--2">
            <div class="adm-field">
                <label for="category_id" class="adm-label">Kategori</label>
                <select id="category_id" name="category_id" class="adm-select" required>
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) old('category_id', $product->category_id) === (string) $cat->id)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="adm-field">
                <label for="name" class="adm-label">Nama Produk</label>
                <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required maxlength="180" class="adm-input">
            </div>

            <div class="adm-field">
                <label for="slug" class="adm-label">Slug URL</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $product->slug) }}" required maxlength="190" class="adm-input">
                <p class="adm-hint">Otomatis mengikuti nama produk jika dikosongkan.</p>
            </div>

            <div class="adm-field">
                <label for="material" class="adm-label">Bahan Utama</label>
                <input id="material" type="text" name="material" value="{{ old('material', $product->material) }}" maxlength="160" placeholder="Contoh: 100% Cotton Combed 20s Heavyweight (225 gsm)" class="adm-input">
                <p class="adm-hint">Tampil pada kartu produk dan detail spesifikasi bahan.</p>
            </div>

            <div class="adm-field">
                <label for="price" class="adm-label">Harga (Rp)</label>
                <input id="price" type="number" name="price" value="{{ old('price', $product->price !== null ? (int) $product->price : '') }}" required min="0" step="1" inputmode="numeric" class="adm-input adm-input--amount">
            </div>

            <div class="adm-field">
                <label for="stock" class="adm-label">Stok Total</label>
                <input id="stock" type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required min="0" class="adm-input">
            </div>

            <div class="adm-field">
                <label for="sort_order" class="adm-label">Urutan Tampil</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 100) }}" min="1" class="adm-input">
                <p class="adm-hint">Angka lebih kecil tampil lebih dulu di Beranda &amp; Koleksi.</p>
            </div>

            <div class="adm-field">
                <span class="adm-label">Visibilitas Beranda</span>
                <label class="adm-checkbox adm-checkbox--box">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))>
                    <span>Tampilkan di Beranda sebagai Produk Unggulan</span>
                </label>
            </div>

            <div class="adm-field adm-col-full">
                <label for="description" class="adm-label">Deskripsi &amp; Spesifikasi Produk</label>
                <textarea id="description" name="description" rows="8" class="adm-textarea">{{ old('description', $product->description) }}</textarea>
                <p class="adm-hint">Pisahkan paragraf dengan baris kosong. Awali baris dengan "- " untuk daftar poin spesifikasi, dan "Perawatan: " untuk kotak panduan perawatan.</p>
            </div>

            <div class="adm-field adm-col-full">
                <span class="adm-label">Ukuran Tersedia</span>
                <div class="adm-size-picks">
                    @foreach($sizes as $size)
                        <label class="adm-size-pill">
                            <input type="checkbox" name="size_ids[]" value="{{ $size->id }}" @checked(in_array($size->id, $checkedSizeIds))>
                            <span>{{ $size->display_name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="adm-card">
        <div class="adm-card-head">
            <h3>Foto Produk</h3>
        </div>

        @if($isEdit && $product->images->isNotEmpty())
            <div class="adm-repeater-list" style="margin-bottom:16px;">
                @foreach($product->images as $img)
                    <div class="adm-repeater-row adm-repeater-row--image">
                        <div class="adm-repeater-img-preview">
                            <img src="{{ $img->resolved_url }}" alt="{{ $img->alt_text ?: $product->name }}" class="adm-thumb" style="width:60px;height:68px;">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Alt Text</label>
                            <input type="text" name="existing_images[{{ $img->id }}][alt_text]" value="{{ $img->alt_text }}" maxlength="180" class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Urutan</label>
                            <input type="number" name="existing_images[{{ $img->id }}][sort_order]" value="{{ $img->sort_order }}" min="0" class="adm-input">
                        </div>
                        <label class="adm-checkbox adm-checkbox--box adm-checkbox--danger">
                            <input type="checkbox" name="delete_image_ids[]" value="{{ $img->id }}">
                            <span>Hapus foto</span>
                        </label>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="adm-form-grid adm-form-grid--2">
            <div class="adm-field">
                <label for="new_images" class="adm-label">Upload Foto Baru</label>
                <input id="new_images" type="file" name="new_images[]" accept="image/*" multiple class="adm-input adm-file">
                <p class="adm-hint">Format JPG, PNG, atau WEBP (maks. 5MB per file).</p>
            </div>
            <div class="adm-field">
                <label for="new_images_alt_0" class="adm-label">Alt Text Foto Baru</label>
                <input id="new_images_alt_0" type="text" name="new_images_alt[0]" placeholder="Contoh: Tampak depan dan belakang" maxlength="180" class="adm-input">
                <p class="adm-hint">Opsional, otomatis mengikuti nama produk jika kosong.</p>
            </div>
        </div>
    </section>

    <section class="adm-card">
        <div class="adm-card-head">
            <h3>Varian (Cutting / Warna)</h3>
            <button type="button" class="adm-btn adm-btn--outline adm-btn--sm" data-add-row="variants">
                <x-admin-icon name="plus" />
                <span>Tambah Varian</span>
            </button>
        </div>

        <div id="variants-list" class="adm-repeater-list">
            @foreach($currentVariants as $vIdx => $variant)
                <div class="adm-repeater-row adm-repeater-row--variant" data-repeater-item>
                    <div class="adm-field">
                        <label class="adm-label">Tipe</label>
                        <input type="text" name="variants[{{ $vIdx }}][variant_type]" value="{{ $variant['variant_type'] ?? '' }}" placeholder="fit / color" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Nama Varian</label>
                        <input type="text" name="variants[{{ $vIdx }}][variant_name]" value="{{ $variant['variant_name'] ?? '' }}" placeholder="Regular Fit / Navy" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Stok</label>
                        <input type="number" name="variants[{{ $vIdx }}][stock]" value="{{ $variant['stock'] ?? 0 }}" min="0" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Tambahan (Rp)</label>
                        <input type="number" name="variants[{{ $vIdx }}][extra_price]" value="{{ $variant['extra_price'] ?? 0 }}" min="0" step="1" inputmode="numeric" class="adm-input adm-input--amount">
                    </div>
                    <button type="button" class="adm-btn adm-btn--danger adm-repeater-remove" data-remove-row><x-admin-icon name="trash" /><span>Hapus</span></button>
                </div>
            @endforeach
        </div>
        <p class="adm-repeater-empty" data-empty-for="variants" @if(!empty($currentVariants)) hidden @endif>
            Belum ada varian. Klik <strong>+ Tambah Varian</strong> jika produk memiliki pilihan cutting atau warna.
        </p>
    </section>

    <section class="adm-card">
        <div class="adm-card-head">
            <h3>Motif (Khusus Batik)</h3>
            <button type="button" class="adm-btn adm-btn--outline adm-btn--sm" data-add-row="motifs">
                <x-admin-icon name="plus" />
                <span>Tambah Motif</span>
            </button>
        </div>

        <div id="motifs-list" class="adm-repeater-list">
            @foreach($currentMotifs as $mIdx => $motif)
                <div class="adm-repeater-row adm-repeater-row--motif" data-repeater-item>
                    <div class="adm-field">
                        <label class="adm-label">Nama Motif</label>
                        <input type="text" name="motifs[{{ $mIdx }}][name]" value="{{ $motif['name'] ?? '' }}" placeholder="Motif Arsitektur" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Stok</label>
                        <input type="number" name="motifs[{{ $mIdx }}][stock]" value="{{ $motif['stock'] ?? 0 }}" min="0" class="adm-input">
                    </div>
                    <button type="button" class="adm-btn adm-btn--danger" data-remove-row><x-admin-icon name="trash" /><span>Hapus</span></button>
                </div>
            @endforeach
        </div>
        <p class="adm-repeater-empty" data-empty-for="motifs" @if(!empty($currentMotifs)) hidden @endif>
            Belum ada motif. Tambahkan motif jika produk memiliki variasi motif seperti batik.
        </p>
    </section>

    <section class="adm-card">
        <div class="adm-card-head">
            <div>
                <h3>Panduan Ukuran (Size Chart dalam cm)</h3>
            </div>
            <button type="button" class="adm-btn adm-btn--outline adm-btn--sm" data-add-row="charts">
                <x-admin-icon name="plus" />
                <span>Tambah Ukuran</span>
            </button>
        </div>

        <div id="charts-list" class="adm-repeater-list">
            @foreach($currentCharts as $cIdx => $chart)
                <div class="adm-repeater-card--chart" data-repeater-item>
                    <div class="adm-chart-top">
                        <div class="adm-field">
                            <label class="adm-label">Cutting / Fit</label>
                            <input type="text" name="size_charts[{{ $cIdx }}][cutting]" value="{{ $chart['cutting'] ?? '' }}" placeholder="Regular Fit" class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Ukuran</label>
                            <input type="text" name="size_charts[{{ $cIdx }}][label]" value="{{ $chart['label'] ?? '' }}" placeholder="M" class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Rekomendasi TB / BB</label>
                            <input type="text" name="size_charts[{{ $cIdx }}][notes]" value="{{ $chart['notes'] ?? '' }}" placeholder="TB 165-173 cm · BB 58-68 kg" class="adm-input">
                        </div>
                        <button type="button" class="adm-btn adm-btn--danger" data-remove-row><x-admin-icon name="trash" /><span>Hapus</span></button>
                    </div>
                    <div class="adm-chart-metrics">
                        <div class="adm-field">
                            <label class="adm-label">Panjang (cm)</label>
                            <input type="number" step="0.5" name="size_charts[{{ $cIdx }}][length_cm]" value="{{ $chart['length_cm'] ?? '' }}" class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Lebar Dada (cm)</label>
                            <input type="number" step="0.5" name="size_charts[{{ $cIdx }}][width_cm]" value="{{ $chart['width_cm'] ?? '' }}" class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Lebar Bahu (cm)</label>
                            <input type="number" step="0.5" name="size_charts[{{ $cIdx }}][shoulder_cm]" value="{{ $chart['shoulder_cm'] ?? '' }}" class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Panjang Lengan (cm)</label>
                            <input type="number" step="0.5" name="size_charts[{{ $cIdx }}][sleeve_cm]" value="{{ $chart['sleeve_cm'] ?? '' }}" class="adm-input">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="adm-repeater-empty" data-empty-for="charts" @if(!empty($currentCharts)) hidden @endif>
            Belum ada data size chart. Klik <strong>+ Tambah Ukuran</strong> untuk melengkapi panduan ukuran produk.
        </p>
    </section>

    <div class="adm-form-actions" style="border-top:none;padding-top:4px;margin-top:0;">
        <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn--outline">
            <x-admin-icon name="x" />
            <span>Batal</span>
        </a>
        <button type="submit" class="adm-btn">
            <x-admin-icon name="save" />
            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' }}</span>
        </button>
    </div>
</form>

<template id="tpl-variants">
    <div class="adm-repeater-row adm-repeater-row--variant" data-repeater-item>
        <div class="adm-field"><label class="adm-label">Tipe</label><input type="text" name="variants[__IDX__][variant_type]" placeholder="fit / color" class="adm-input"></div>
        <div class="adm-field"><label class="adm-label">Nama Varian</label><input type="text" name="variants[__IDX__][variant_name]" placeholder="Regular Fit / Navy" class="adm-input"></div>
        <div class="adm-field"><label class="adm-label">Stok</label><input type="number" name="variants[__IDX__][stock]" value="10" min="0" class="adm-input"></div>
        <div class="adm-field"><label class="adm-label">Tambahan (Rp)</label><input type="number" name="variants[__IDX__][extra_price]" value="0" min="0" step="1" inputmode="numeric" class="adm-input adm-input--amount"></div>
        <button type="button" class="adm-btn adm-btn--danger adm-repeater-remove" data-remove-row><x-admin-icon name="trash" /><span>Hapus</span></button>
    </div>
</template>

<template id="tpl-motifs">
    <div class="adm-repeater-row adm-repeater-row--motif" data-repeater-item>
        <div class="adm-field"><label class="adm-label">Nama Motif</label><input type="text" name="motifs[__IDX__][name]" placeholder="Motif Baru" class="adm-input"></div>
        <div class="adm-field"><label class="adm-label">Stok</label><input type="number" name="motifs[__IDX__][stock]" value="10" min="0" class="adm-input"></div>
        <button type="button" class="adm-btn adm-btn--danger" data-remove-row><x-admin-icon name="trash" /><span>Hapus</span></button>
    </div>
</template>

<template id="tpl-charts">
    <div class="adm-repeater-card--chart" data-repeater-item>
        <div class="adm-chart-top">
            <div class="adm-field"><label class="adm-label">Cutting / Fit</label><input type="text" name="size_charts[__IDX__][cutting]" placeholder="Regular Fit" class="adm-input"></div>
            <div class="adm-field"><label class="adm-label">Ukuran</label><input type="text" name="size_charts[__IDX__][label]" placeholder="M" class="adm-input"></div>
            <div class="adm-field"><label class="adm-label">Rekomendasi TB / BB</label><input type="text" name="size_charts[__IDX__][notes]" placeholder="TB 165-173 cm · BB 58-68 kg" class="adm-input"></div>
            <button type="button" class="adm-btn adm-btn--danger" data-remove-row><x-admin-icon name="trash" /><span>Hapus</span></button>
        </div>
        <div class="adm-chart-metrics">
            <div class="adm-field"><label class="adm-label">Panjang (cm)</label><input type="number" step="0.5" name="size_charts[__IDX__][length_cm]" class="adm-input"></div>
            <div class="adm-field"><label class="adm-label">Lebar Dada (cm)</label><input type="number" step="0.5" name="size_charts[__IDX__][width_cm]" class="adm-input"></div>
            <div class="adm-field"><label class="adm-label">Lebar Bahu (cm)</label><input type="number" step="0.5" name="size_charts[__IDX__][shoulder_cm]" class="adm-input"></div>
            <div class="adm-field"><label class="adm-label">Panjang Lengan (cm)</label><input type="number" step="0.5" name="size_charts[__IDX__][sleeve_cm]" class="adm-input"></div>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
    (function () {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        let slugEdited = Boolean(slugInput && slugInput.value.trim() !== '');

        if (slugInput) {
            slugInput.addEventListener('input', function () {
                slugEdited = slugInput.value.trim() !== '';
            });
        }
        if (nameInput && slugInput) {
            nameInput.addEventListener('input', function () {
                if (slugEdited) return;
                slugInput.value = nameInput.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            });
        }

        const counters = {
            variants: document.querySelectorAll('#variants-list [data-repeater-item]').length,
            motifs: document.querySelectorAll('#motifs-list [data-repeater-item]').length,
            charts: document.querySelectorAll('#charts-list [data-repeater-item]').length,
        };

        function syncEmptyNotice(key) {
            const list = document.getElementById(key + '-list');
            const notice = document.querySelector('[data-empty-for="' + key + '"]');
            if (list && notice) {
                notice.hidden = list.querySelectorAll('[data-repeater-item]').length > 0;
            }
        }

        document.querySelectorAll('[data-add-row]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const key = btn.dataset.addRow;
                const tpl = document.getElementById('tpl-' + key);
                const list = document.getElementById(key + '-list');
                if (!tpl || !list) return;
                const html = tpl.innerHTML.replace(/__IDX__/g, String(counters[key]++));
                const wrap = document.createElement('div');
                wrap.innerHTML = html.trim();
                if (wrap.firstElementChild) {
                    list.appendChild(wrap.firstElementChild);
                    syncEmptyNotice(key);
                }
            });
        });

        document.addEventListener('click', function (e) {
            const removeBtn = e.target.closest('[data-remove-row]');
            if (!removeBtn) return;
            const item = removeBtn.closest('[data-repeater-item]');
            const list = item ? item.parentElement : null;
            if (item) item.remove();
            if (list && list.id.endsWith('-list')) {
                syncEmptyNotice(list.id.replace(/-list$/, ''));
            }
        });
    })();
</script>
@endpush
