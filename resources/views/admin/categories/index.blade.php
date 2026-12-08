@extends('admin.layouts.app')

@section('title', 'Kategori')

@section('content')
@php
    $isEditing = $editingCategory !== null;
    $formAction = $isEditing
        ? route('admin.categories.update', $editingCategory)
        : route('admin.categories.store');
@endphp

<div class="adm-page-head">
    <div>
        <h2>Kategori Koleksi</h2>
        <p>Kelola kategori produk yang muncul sebagai filter di halaman koleksi.</p>
    </div>
</div>

<div class="adm-split adm-split--stretch">
    <section class="adm-card">
        <div class="adm-card-head">
            <h3>Daftar Kategori</h3>
            <span class="adm-muted">{{ $categories->count() }} kategori</span>
        </div>

        @if($categories->isEmpty())
            <div class="adm-empty">Belum ada kategori.</div>
        @else
            <div class="adm-table-scroll">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Slug</th>
                            <th>Produk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr class="{{ $editingCategory?->id === $category->id ? 'adm-row-editing' : '' }}">
                                <td>
                                    <div class="adm-media-cell">
                                        @if($category->resolved_url)
                                            <img src="{{ $category->resolved_url }}" alt="{{ $category->name }}" class="adm-thumb adm-thumb--round" width="44" height="44">
                                        @endif
                                        <div>
                                            <strong>{{ $category->name }}</strong>
                                            @if($category->description)
                                                <div class="adm-muted">{{ \Illuminate\Support\Str::limit($category->description, 60) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td><span class="adm-badge">{{ $category->slug }}</span></td>
                                <td class="adm-num">{{ $category->products_count }}</td>
                                <td>
                                    <div class="adm-btn-group">
                                        <a href="{{ route('admin.categories.index', ['edit' => $category->id]) }}#category-form-card" class="adm-btn adm-btn--outline adm-btn--sm">
                                            <x-admin-icon name="edit" />
                                            <span>Edit</span>
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" data-confirm="Hapus kategori {{ $category->name }}?" data-confirm-title="Hapus Kategori" data-confirm-cta="Ya, Hapus" data-confirm-tone="danger">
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

    <section id="category-form-card" class="adm-card {{ $isEditing ? 'adm-card--editing' : '' }}">
        <div class="adm-card-head">
            <h3>{{ $isEditing ? 'Edit Kategori: ' . $editingCategory->name : 'Tambah Kategori Baru' }}</h3>
            @if($isEditing)
                <a href="{{ route('admin.categories.index') }}" class="adm-btn adm-btn--outline adm-btn--sm">
                    <x-admin-icon name="x" />
                    <span>Batal</span>
                </a>
            @endif
        </div>

        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="adm-form-stack">
            @csrf
            @if($isEditing)
                @method('PUT')
            @endif

            <div class="adm-form-grid adm-form-grid--2">
                <div class="adm-field">
                    <label for="cat-name" class="adm-label">Nama Kategori</label>
                    <input id="cat-name" type="text" name="name" value="{{ old('name', $editingCategory?->name) }}" required maxlength="80" placeholder="Contoh: Hoodie" class="adm-input">
                </div>

                <div class="adm-field">
                    <label for="cat-slug" class="adm-label">Slug</label>
                    <input id="cat-slug" type="text" name="slug" value="{{ old('slug', $editingCategory?->slug) }}" @if($isEditing) required @endif maxlength="50" placeholder="hoodie" class="adm-input">
                    @unless($isEditing)
                        <p class="adm-hint">Otomatis jika kosong.</p>
                    @endunless
                </div>

                <div class="adm-field adm-col-full">
                    <label for="cat-desc" class="adm-label">Deskripsi</label>
                    <textarea id="cat-desc" name="description" rows="2" class="adm-textarea">{{ old('description', $editingCategory?->description) }}</textarea>
                </div>

                <div class="adm-field adm-col-full">
                    <label for="cat-image" class="adm-label">{{ $isEditing ? 'Ganti Gambar Kategori' : 'Gambar Kategori' }}</label>
                    <input id="cat-image" type="file" name="image" accept="image/*" class="adm-input adm-file">
                    <p class="adm-hint">Opsional · JPG, PNG, atau WEBP (maks. 5MB).</p>
                </div>
            </div>

            <div class="adm-form-actions">
                @if($isEditing)
                    <a href="{{ route('admin.categories.index') }}" class="adm-btn adm-btn--outline">
                        <x-admin-icon name="x" />
                        <span>Batal</span>
                    </a>
                @endif
                <button type="submit" class="adm-btn {{ $isEditing ? '' : 'adm-btn--block' }}">
                    <x-admin-icon :name="$isEditing ? 'save' : 'plus'" />
                    <span>{{ $isEditing ? 'Simpan Perubahan' : 'Tambah Kategori' }}</span>
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
