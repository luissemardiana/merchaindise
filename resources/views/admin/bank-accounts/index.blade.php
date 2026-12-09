@extends('admin.layouts.app')

@section('title', 'Rekening & QRIS')

@section('content')
@php
    $isEditing = $editingBank !== null;
    $formAction = $isEditing
        ? route('admin.bank-accounts.update', $editingBank)
        : route('admin.bank-accounts.store');

    $activeType = old(
        'payment_type',
        $isEditing
            ? ($editingBank->payment_type ?: \App\Models\BankAccount::TYPE_BANK)
            : ($defaultType ?? \App\Models\BankAccount::TYPE_BANK)
    );
    if (! in_array($activeType, [\App\Models\BankAccount::TYPE_BANK, \App\Models\BankAccount::TYPE_QRIS], true)) {
        $activeType = \App\Models\BankAccount::TYPE_BANK;
    }

    $isQrisMode = $activeType === \App\Models\BankAccount::TYPE_QRIS;
    $hasExistingQrisImage = $isEditing && (bool) $editingBank->qris_image_url;
    $bankCount = $bankAccounts->filter(fn ($item) => ! $item->isQris())->count();
    $qrisCount = $bankAccounts->filter(fn ($item) => $item->isQris())->count();
@endphp

<div class="adm-page-head">
    <div>
        <h2>Rekening &amp; QRIS</h2>
        <p>Semua rekening bank dan QRIS yang berstatus aktif otomatis dikirim ke pembeli saat klik <strong>Kirim Tagihan WA</strong>.</p>
    </div>
    <div class="adm-btn-group">
        @if($isEditing)
            <a href="{{ route('admin.bank-accounts.index', ['type' => 'bank']) }}#bank-form-card" class="adm-btn adm-btn--outline">
                <x-admin-icon name="plus" />
                <span>Tambah Rekening</span>
            </a>
            <a href="{{ route('admin.bank-accounts.index', ['type' => 'qris']) }}#bank-form-card" class="adm-btn">
                <x-admin-icon name="qr" />
                <span>Tambah QRIS</span>
            </a>
        @else
            <button type="button" class="adm-btn adm-btn--outline" data-quick-add-type="bank">
                <x-admin-icon name="plus" />
                <span>Tambah Rekening</span>
            </button>
            <button type="button" class="adm-btn" data-quick-add-type="qris">
                <x-admin-icon name="qr" />
                <span>Tambah QRIS</span>
            </button>
        @endif
    </div>
</div>

<div class="adm-split adm-split--stretch">
    <section class="adm-card">
        <div class="adm-card-head">
            <h3>Daftar Metode Pembayaran</h3>
            <span class="adm-muted">{{ $bankCount }} rekening &middot; {{ $qrisCount }} QRIS</span>
        </div>

        @if($bankAccounts->isEmpty())
            <div class="adm-empty">Belum ada rekening bank atau QRIS tersimpan.</div>
        @else
            <div class="adm-table-scroll">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Metode &amp; Pemilik</th>
                            <th>Detail Pembayaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bankAccounts as $bank)
                            <tr class="{{ $editingBank?->id === $bank->id ? 'adm-row-editing' : '' }}">
                                <td>
                                    @if($bank->isQris())
                                        <div class="adm-media-cell">
                                            @if($bank->qris_image_url)
                                                <a href="{{ $bank->publicQrisUrl() }}" target="_blank" rel="noopener" title="Lihat halaman QRIS">
                                                    <img src="{{ $bank->qris_image_url }}" alt="QRIS {{ $bank->bank_name }}" class="adm-qris-thumb" width="44" height="44">
                                                </a>
                                            @endif
                                            <div>
                                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                                    <strong>{{ $bank->bank_name }}</strong>
                                                    <span class="adm-badge adm-badge--info">QRIS</span>
                                                </div>
                                                <div class="adm-muted">Merchant: {{ $bank->account_name }}</div>
                                            </div>
                                        </div>
                                    @else
                                        <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                            <strong>{{ $bank->bank_name }}</strong>
                                            <span class="adm-badge">Bank</span>
                                        </div>
                                        <div class="adm-muted">a.n. {{ $bank->account_name }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($bank->isQris())
                                        @if(filled($bank->account_number))
                                            <div class="adm-num"><strong>{{ $bank->account_number }}</strong></div>
                                        @endif
                                        @if($bank->publicQrisUrl())
                                            <a href="{{ $bank->publicQrisUrl() }}" target="_blank" rel="noopener" class="adm-link" style="font-size:0.84rem;">
                                                Lihat halaman QRIS
                                            </a>
                                        @else
                                            <span class="adm-muted">Belum ada gambar</span>
                                        @endif
                                    @else
                                        <strong class="adm-num">{{ $bank->account_number }}</strong>
                                    @endif
                                </td>
                                <td>
                                    @if($bank->is_active)
                                        <span class="adm-badge adm-badge--success">Aktif</span>
                                    @else
                                        <span class="adm-badge">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="adm-btn-group">
                                        <a href="{{ route('admin.bank-accounts.index', ['edit' => $bank->id]) }}#bank-form-card" class="adm-btn adm-btn--outline adm-btn--sm">
                                            <x-admin-icon name="edit" />
                                            <span>Edit</span>
                                        </a>
                                        <form
                                            action="{{ route('admin.bank-accounts.destroy', $bank) }}"
                                            method="POST"
                                            data-confirm="Hapus {{ $bank->isQris() ? 'QRIS' : 'rekening' }} {{ $bank->bank_name }}?"
                                            data-confirm-title="Hapus {{ $bank->isQris() ? 'QRIS' : 'Rekening' }}"
                                            data-confirm-cta="Ya, Hapus"
                                            data-confirm-tone="danger"
                                        >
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

    <section id="bank-form-card" class="adm-card {{ $isEditing ? 'adm-card--editing' : '' }}">
        <div class="adm-card-head">
            <h3 id="bank-form-title">
                @if($isEditing)
                    {{ $editingBank->isQris() ? 'Edit QRIS: ' . $editingBank->bank_name : 'Edit Rekening: ' . $editingBank->bank_name }}
                @else
                    {{ $isQrisMode ? 'Tambah QRIS Baru' : 'Tambah Rekening Baru' }}
                @endif
            </h3>
            @if($isEditing)
                <a href="{{ route('admin.bank-accounts.index') }}" class="adm-btn adm-btn--outline adm-btn--sm">
                    <x-admin-icon name="x" />
                    <span>Batal</span>
                </a>
            @endif
        </div>

        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="adm-form-stack" id="payment-method-form">
            @csrf
            @if($isEditing)
                @method('PUT')
            @endif

            <div class="adm-field">
                <span class="adm-label">Tipe Pembayaran</span>
                <div class="adm-type-switch" role="radiogroup" aria-label="Pilih tipe metode pembayaran">
                    <label class="adm-type-option">
                        <input type="radio" name="payment_type" value="bank" @checked(! $isQrisMode)>
                        <span class="adm-type-option-copy">
                            <strong>Transfer Bank</strong>
                            <span>BCA, Mandiri, BNI, BRI, dll.</span>
                        </span>
                    </label>
                    <label class="adm-type-option">
                        <input type="radio" name="payment_type" value="qris" @checked($isQrisMode)>
                        <span class="adm-type-option-copy">
                            <strong>QRIS</strong>
                            <span>Upload gambar QRIS toko</span>
                        </span>
                    </label>
                </div>
            </div>

            <div class="adm-form-grid adm-form-grid--2">
                <div class="adm-field">
                    <label for="bank-name" id="bank-name-label" class="adm-label">
                        {{ $isQrisMode ? 'Label QRIS' : 'Nama Bank' }}
                    </label>
                    <input
                        id="bank-name"
                        type="text"
                        name="bank_name"
                        value="{{ old('bank_name', $editingBank?->bank_name) }}"
                        @if(! $isQrisMode) required @endif
                        maxlength="80"
                        placeholder="{{ $isQrisMode ? 'QRIS / QRIS MBAUNIFORM' : 'BCA / Mandiri / BNI' }}"
                        class="adm-input"
                    >
                    <p id="bank-name-hint" class="adm-hint" @if(! $isQrisMode) hidden @endif>
                        Opsional &middot; otomatis diisi "QRIS" jika dikosongkan.
                    </p>
                </div>

                <div class="adm-field">
                    <label for="acc-num" id="acc-num-label" class="adm-label">
                        {{ $isQrisMode ? 'NMID / Kode Merchant (Opsional)' : 'Nomor Rekening' }}
                    </label>
                    <input
                        id="acc-num"
                        type="text"
                        name="account_number"
                        value="{{ old('account_number', $editingBank?->account_number) }}"
                        @if(! $isQrisMode) required @endif
                        maxlength="60"
                        placeholder="{{ $isQrisMode ? 'Contoh: ID1020034567890' : 'Contoh: 1234567890' }}"
                        class="adm-input"
                    >
                </div>

                <div class="adm-field adm-col-full">
                    <label for="acc-name" id="acc-name-label" class="adm-label">
                        {{ $isQrisMode ? 'Nama Merchant QRIS' : 'Atas Nama' }}
                    </label>
                    <input
                        id="acc-name"
                        type="text"
                        name="account_name"
                        value="{{ old('account_name', $editingBank?->account_name) }}"
                        required
                        maxlength="120"
                        placeholder="{{ $isQrisMode ? 'Contoh: MBAUNIFORM / TRIWEAR INDONESIA' : 'Nama pemilik rekening' }}"
                        class="adm-input"
                    >
                </div>

                <div class="adm-field adm-col-full" id="qris-image-field" @if(! $isQrisMode) hidden @endif>
                    <label for="qris-image" class="adm-label">
                        {{ $hasExistingQrisImage ? 'Ganti Gambar QRIS (Opsional)' : 'Gambar QRIS' }}
                    </label>

                    <div id="qris-preview-box" class="adm-qris-preview" @if(! $hasExistingQrisImage) hidden @endif>
                        <img
                            id="qris-preview-img"
                            src="{{ $hasExistingQrisImage ? $editingBank->qris_image_url : '' }}"
                            alt="Preview QRIS"
                        >
                        <div class="adm-qris-preview-meta">
                            <strong id="qris-preview-caption" style="color:var(--adm-ink);">
                                {{ $hasExistingQrisImage ? 'QRIS tersimpan saat ini' : 'Preview gambar QRIS' }}
                            </strong>
                            @if($hasExistingQrisImage && $editingBank->publicQrisUrl())
                                <a href="{{ $editingBank->publicQrisUrl() }}" target="_blank" rel="noopener" class="adm-link">
                                    Buka halaman scan QRIS
                                </a>
                            @else
                                <span>Siap disimpan dan dikirim ke tagihan WhatsApp pembeli.</span>
                            @endif
                        </div>
                    </div>

                    <input
                        id="qris-image"
                        type="file"
                        name="qris_image"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="adm-input adm-file"
                        @if($isQrisMode && ! $hasExistingQrisImage) required @endif
                    >
                    <p class="adm-hint">Format JPG, PNG, atau WEBP (maks. 5MB). Saat kirim tagihan WA, gambar QRIS otomatis disalin (Desktop: tekan Ctrl+V di chat) atau langsung dibagikan sebagai foto di HP.</p>
                </div>

                <div class="adm-field adm-col-full">
                    <span class="adm-label">Status Tampilan</span>
                    <label class="adm-checkbox adm-checkbox--box">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $editingBank ? $editingBank->is_active : true))>
                        <span>Aktif digunakan untuk transaksi &amp; tagihan WA</span>
                    </label>
                </div>
            </div>

            <div class="adm-form-actions">
                @if($isEditing)
                    <a href="{{ route('admin.bank-accounts.index') }}" class="adm-btn adm-btn--outline">
                        <x-admin-icon name="x" />
                        <span>Batal</span>
                    </a>
                @endif
                <button type="submit" class="adm-btn {{ $isEditing ? '' : 'adm-btn--block' }}">
                    <x-admin-icon :name="$isEditing ? 'save' : 'plus'" />
                    <span id="bank-submit-label">
                        @if($isEditing)
                            Simpan Perubahan
                        @else
                            {{ $isQrisMode ? 'Simpan QRIS' : 'Tambah Rekening' }}
                        @endif
                    </span>
                </button>
            </div>
        </form>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const isEditing = {{ $isEditing ? 'true' : 'false' }};
        const hasExistingQrisImage = {{ $hasExistingQrisImage ? 'true' : 'false' }};
        const radios = document.querySelectorAll('input[name="payment_type"]');
        const formCard = document.getElementById('bank-form-card');
        const formTitle = document.getElementById('bank-form-title');
        const submitLabel = document.getElementById('bank-submit-label');

        const bankNameLabel = document.getElementById('bank-name-label');
        const bankNameInput = document.getElementById('bank-name');
        const bankNameHint = document.getElementById('bank-name-hint');

        const accNumLabel = document.getElementById('acc-num-label');
        const accNumInput = document.getElementById('acc-num');

        const accNameLabel = document.getElementById('acc-name-label');
        const accNameInput = document.getElementById('acc-name');

        const qrisField = document.getElementById('qris-image-field');
        const qrisInput = document.getElementById('qris-image');
        const qrisPreviewBox = document.getElementById('qris-preview-box');
        const qrisPreviewImg = document.getElementById('qris-preview-img');
        const qrisPreviewCaption = document.getElementById('qris-preview-caption');

        let previewObjectUrl = null;

        function applyMode(type) {
            const isQris = type === 'qris';

            if (!isEditing && formTitle) {
                formTitle.textContent = isQris ? 'Tambah QRIS Baru' : 'Tambah Rekening Baru';
            }
            if (!isEditing && submitLabel) {
                submitLabel.textContent = isQris ? 'Simpan QRIS' : 'Tambah Rekening';
            }

            if (bankNameLabel) {
                bankNameLabel.textContent = isQris ? 'Label QRIS' : 'Nama Bank';
            }
            if (bankNameInput) {
                bankNameInput.required = !isQris;
                bankNameInput.placeholder = isQris ? 'QRIS / QRIS MBAUNIFORM' : 'BCA / Mandiri / BNI';
            }
            if (bankNameHint) {
                bankNameHint.hidden = !isQris;
            }

            if (accNumLabel) {
                accNumLabel.textContent = isQris ? 'NMID / Kode Merchant (Opsional)' : 'Nomor Rekening';
            }
            if (accNumInput) {
                accNumInput.required = !isQris;
                accNumInput.placeholder = isQris ? 'Contoh: ID1020034567890' : 'Contoh: 1234567890';
            }

            if (accNameLabel) {
                accNameLabel.textContent = isQris ? 'Nama Merchant QRIS' : 'Atas Nama';
            }
            if (accNameInput) {
                accNameInput.placeholder = isQris ? 'Contoh: MBAUNIFORM / TRIWEAR INDONESIA' : 'Nama pemilik rekening';
            }

            if (qrisField) {
                qrisField.hidden = !isQris;
            }
            if (qrisInput) {
                qrisInput.required = isQris && !hasExistingQrisImage;
            }
        }

        radios.forEach(function (radio) {
            radio.addEventListener('change', function () {
                if (radio.checked) {
                    applyMode(radio.value);
                }
            });
        });

        document.querySelectorAll('[data-quick-add-type]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetType = btn.dataset.quickAddType;
                const radio = document.querySelector('input[name="payment_type"][value="' + targetType + '"]');
                if (radio) {
                    radio.checked = true;
                    applyMode(targetType);
                }
                if (formCard) {
                    formCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                if (targetType === 'qris' && accNameInput) {
                    accNameInput.focus();
                } else if (bankNameInput) {
                    bankNameInput.focus();
                }
            });
        });

        if (qrisInput && qrisPreviewBox && qrisPreviewImg) {
            qrisInput.addEventListener('change', function () {
                const file = qrisInput.files && qrisInput.files[0];
                if (!file) return;
                if (previewObjectUrl) {
                    URL.revokeObjectURL(previewObjectUrl);
                }
                previewObjectUrl = URL.createObjectURL(file);
                qrisPreviewImg.src = previewObjectUrl;
                if (qrisPreviewCaption) {
                    qrisPreviewCaption.textContent = file.name;
                }
                qrisPreviewBox.hidden = false;
            });
        }

        const checkedRadio = document.querySelector('input[name="payment_type"]:checked');
        if (checkedRadio) {
            applyMode(checkedRadio.value);
        }
    })();
</script>
@endpush
