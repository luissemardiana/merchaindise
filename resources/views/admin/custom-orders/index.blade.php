@extends('admin.layouts.app')

@section('title', 'Custom Order')

@section('content')
@php
    $isEditing = $editingCustomOrder !== null;
    $formAction = $isEditing
        ? route('admin.custom-orders.update', $editingCustomOrder)
        : route('admin.custom-orders.store');
@endphp

<div class="adm-page-head">
    <div>
        <h2>Permintaan Custom Order</h2>
        <p>
            Catat dan pantau proyek custom organisasi, himpunan, dan angkatan.
            <strong>{{ $counts['active'] }}</strong> aktif &middot;
            <strong>{{ $counts['confirmed'] }}</strong> dikonfirmasi &middot;
            <strong>{{ $counts['completed'] }}</strong> selesai.
        </p>
    </div>
</div>

<div class="adm-split adm-split--stretch">
    <section class="adm-card">
        <form method="GET" action="{{ route('admin.custom-orders.index') }}" class="adm-filter-bar">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari pemesan, WhatsApp, atau detail..."
                class="adm-input"
                aria-label="Cari custom order"
            >
            <select name="status" class="adm-select" aria-label="Filter status custom order">
                <option value="">Semua Status</option>
                <option value="consultation" @selected($status === 'consultation')>Konsultasi</option>
                <option value="quoted" @selected($status === 'quoted')>Penawaran Dikirim</option>
                <option value="confirmed" @selected($status === 'confirmed')>Dikonfirmasi</option>
                <option value="completed" @selected($status === 'completed')>Selesai</option>
            </select>
            <div class="adm-filter-actions">
                <button type="submit" class="adm-btn adm-btn--ink">
                    <x-admin-icon name="filter" />
                    <span>Filter</span>
                </button>
                @if($search !== '' || $status !== '')
                    <a href="{{ route('admin.custom-orders.index') }}" class="adm-btn adm-btn--outline">
                        <x-admin-icon name="rotate" />
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>

        @if($customOrders->isEmpty())
            <div class="adm-empty">Belum ada data custom order.</div>
        @else
            <div class="adm-table-scroll">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Pemesan</th>
                            <th>Kategori</th>
                            <th>Qty</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customOrders as $co)
                            @php
                                $statusMeta = match ($co->status) {
                                    'completed' => ['Selesai', 'adm-badge--success'],
                                    'confirmed' => ['Dikonfirmasi', 'adm-badge--info'],
                                    'quoted' => ['Penawaran Dikirim', 'adm-badge--warn'],
                                    default => ['Konsultasi', ''],
                                };
                            @endphp
                            <tr class="{{ $editingCustomOrder?->id === $co->id ? 'adm-row-editing' : '' }}">
                                <td>
                                    <strong>{{ $co->customer_name ?: 'Tanpa Nama' }}</strong>
                                    @if($co->whatsapp)
                                        <div class="adm-muted">{{ $co->whatsapp }}</div>
                                    @endif
                                    @if($co->details)
                                        <div class="adm-muted">{{ \Illuminate\Support\Str::limit($co->details, 70) }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="adm-badge">
                                        {{ match ($co->category_key) { 'korsa' => 'Kemeja Korsa', default => ucfirst($co->category_key) } }}
                                    </span>
                                </td>
                                <td class="adm-num">{{ $co->quantity ?? '-' }}</td>
                                <td><span class="adm-badge {{ $statusMeta[1] }}">{{ $statusMeta[0] }}</span></td>
                                <td>
                                    <div class="adm-btn-group">
                                        @if($co->whatsapp)
                                            @php
                                                $coDigits = preg_replace('/[^0-9]/', '', (string) $co->whatsapp);
                                                if (str_starts_with($coDigits, '0')) {
                                                    $coDigits = '62' . substr($coDigits, 1);
                                                }
                                                $catLabel = match ($co->category_key) { 'korsa' => 'Kemeja Korsa', default => ucfirst($co->category_key) };
                                                $followMsg = 'Halo ' . ($co->customer_name ?: 'Kak') . ", terkait konsultasi Custom {$catLabel} di MBAUNIFORM, apakah ada update lebih lanjut?";
                                            @endphp
                                            <a href="https://wa.me/{{ $coDigits }}?text={{ rawurlencode($followMsg) }}" target="_blank" rel="noopener" class="adm-btn adm-btn--outline adm-btn--sm">
                                                <x-admin-icon name="chat" />
                                                <span>WA</span>
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.custom-orders.index', array_filter(['q' => $search ?: null, 'status' => $status ?: null, 'edit' => $co->id])) }}#custom-order-form-card" class="adm-btn adm-btn--outline adm-btn--sm">
                                            <x-admin-icon name="edit" />
                                            <span>Edit</span>
                                        </a>
                                        <form action="{{ route('admin.custom-orders.destroy', $co) }}" method="POST" data-confirm="Hapus catatan custom order ini?" data-confirm-title="Hapus Custom Order" data-confirm-cta="Ya, Hapus" data-confirm-tone="danger">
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

    <section id="custom-order-form-card" class="adm-card {{ $isEditing ? 'adm-card--editing' : '' }}">
        <div class="adm-card-head">
            <h3>{{ $isEditing ? 'Edit Custom Order' : 'Catat Custom Order' }}</h3>
            @if($isEditing)
                <a href="{{ route('admin.custom-orders.index') }}" class="adm-btn adm-btn--outline adm-btn--sm">
                    <x-admin-icon name="x" />
                    <span>Batal</span>
                </a>
            @endif
        </div>

        <form action="{{ $formAction }}" method="POST" class="adm-form-stack">
            @csrf
            @if($isEditing)
                @method('PUT')
            @endif

            <div class="adm-form-grid adm-form-grid--2">
                <div class="adm-field">
                    <label for="co-cat" class="adm-label">Kategori</label>
                    @php $selectedCat = old('category_key', $editingCustomOrder?->category_key ?? 'jaket'); @endphp
                    <select id="co-cat" name="category_key" class="adm-select" required>
                        <option value="jaket" @selected($selectedCat === 'jaket')>Jaket</option>
                        <option value="batik" @selected($selectedCat === 'batik')>Batik</option>
                        <option value="kaos" @selected($selectedCat === 'kaos')>Kaos</option>
                        <option value="korsa" @selected($selectedCat === 'korsa')>Kemeja Korsa</option>
                        <option value="custom" @selected($selectedCat === 'custom')>Custom Lainnya</option>
                    </select>
                </div>

                <div class="adm-field">
                    <label for="co-status" class="adm-label">Status</label>
                    @php $selectedStatus = old('status', $editingCustomOrder?->status ?? 'consultation'); @endphp
                    <select id="co-status" name="status" class="adm-select" required>
                        <option value="consultation" @selected($selectedStatus === 'consultation')>Konsultasi</option>
                        <option value="quoted" @selected($selectedStatus === 'quoted')>Penawaran Dikirim</option>
                        <option value="confirmed" @selected($selectedStatus === 'confirmed')>Dikonfirmasi</option>
                        <option value="completed" @selected($selectedStatus === 'completed')>Selesai</option>
                    </select>
                </div>

                <div class="adm-field">
                    <label for="co-name" class="adm-label">Nama Pemesan</label>
                    <input id="co-name" type="text" name="customer_name" value="{{ old('customer_name', $editingCustomOrder?->customer_name) }}" maxlength="150" placeholder="Contoh: HMP UGM" class="adm-input">
                </div>

                <div class="adm-field">
                    <label for="co-wa" class="adm-label">No. WhatsApp</label>
                    <input id="co-wa" type="text" name="whatsapp" value="{{ old('whatsapp', $editingCustomOrder?->whatsapp) }}" maxlength="30" placeholder="08xxxxxxxxxx" class="adm-input">
                </div>

                <div class="adm-field adm-col-full">
                    <label for="co-qty" class="adm-label">Estimasi Jumlah (pcs)</label>
                    <input id="co-qty" type="number" name="quantity" value="{{ old('quantity', $editingCustomOrder?->quantity) }}" min="1" placeholder="Contoh: 50" class="adm-input">
                </div>

                <div class="adm-field adm-col-full">
                    <label for="co-details" class="adm-label">Detail Kebutuhan</label>
                    <textarea id="co-details" name="details" rows="2" class="adm-textarea">{{ old('details', $editingCustomOrder?->details) }}</textarea>
                </div>
            </div>

            <div class="adm-form-actions">
                @if($isEditing)
                    <a href="{{ route('admin.custom-orders.index') }}" class="adm-btn adm-btn--outline">
                        <x-admin-icon name="x" />
                        <span>Batal</span>
                    </a>
                @endif
                <button type="submit" class="adm-btn {{ $isEditing ? '' : 'adm-btn--block' }}">
                    <x-admin-icon :name="$isEditing ? 'save' : 'plus'" />
                    <span>{{ $isEditing ? 'Simpan Perubahan' : 'Simpan Custom Order' }}</span>
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
