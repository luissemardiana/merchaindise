@extends('admin.layouts.app')

@section('title', 'Produk')

@section('content')
<div class="adm-page-head">
    <div>
        <h2>Katalog Produk</h2>
        <p>Atur produk, bahan, varian, motif, galeri foto, dan tabel size chart.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="adm-btn">
        <x-admin-icon name="plus" />
        <span>Tambah Produk</span>
    </a>
</div>

<section class="adm-card">
    <form method="GET" action="{{ route('admin.products.index') }}" class="adm-filter-bar">
        <input
            type="search"
            name="q"
            value="{{ $search }}"
            placeholder="Cari nama produk, slug, atau bahan..."
            class="adm-input"
            aria-label="Cari produk"
        >
        <select name="category_id" class="adm-select" aria-label="Filter kategori">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <div class="adm-filter-actions">
            <button type="submit" class="adm-btn adm-btn--ink">
                <x-admin-icon name="filter" />
                <span>Filter</span>
            </button>
            @if($search !== '' || $categoryId)
                <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn--outline">
                    <x-admin-icon name="rotate" />
                    <span>Reset</span>
                </a>
            @endif
        </div>
    </form>

    @if($products->isEmpty())
        <div class="adm-empty">Belum ada produk yang sesuai.</div>
    @else
        <div class="adm-table-scroll">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Spec</th>
                        <th>Beranda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        @php
                            $thumb = $product->images->first()?->resolved_url ?? asset('assets/images/custom-apparel.png');
                        @endphp
                        <tr>
                            <td>
                                <div class="adm-media-cell">
                                    <img src="{{ $thumb }}" alt="{{ $product->name }}" class="adm-thumb" width="48" height="54">
                                    <div style="min-width:0;">
                                        <strong>{{ $product->name }}</strong>
                                        <div class="adm-muted" style="max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                            {{ $product->material ?: $product->slug }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="adm-badge">{{ $product->category?->name ?? '-' }}</span></td>
                            <td class="adm-num"><strong>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</strong></td>
                            <td class="adm-num">{{ $product->stock }}</td>
                            <td class="adm-muted adm-num">
                                {{ $product->size_charts_count }} size &middot; {{ $product->variants_count }} varian
                            </td>
                            <td>
                                @if($product->is_featured)
                                    <span class="adm-badge adm-badge--success">Unggulan</span>
                                @else
                                    <span class="adm-muted">Standar</span>
                                @endif
                            </td>
                            <td>
                                <div class="adm-btn-group">
                                    <a href="{{ route('product', $product->slug) }}" target="_blank" rel="noopener" class="adm-btn adm-btn--outline adm-btn--sm">
                                        <x-admin-icon name="eye" />
                                        <span>Lihat</span>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="adm-btn adm-btn--outline adm-btn--sm">
                                        <x-admin-icon name="edit" />
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" data-confirm="Hapus produk {{ $product->name }}? Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus Produk" data-confirm-cta="Ya, Hapus" data-confirm-tone="danger">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">
                                            <x-admin-icon name="trash" />
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
