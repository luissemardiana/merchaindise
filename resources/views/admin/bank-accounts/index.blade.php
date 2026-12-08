@extends('admin.layouts.app')

@section('title', 'Rekening Bank')

@section('content')
@php
    $isEditing = $editingBank !== null;
    $formAction = $isEditing
        ? route('admin.bank-accounts.update', $editingBank)
        : route('admin.bank-accounts.store');
@endphp

<div class="adm-page-head">
    <div>
        <h2>Rekening Bank Tujuan</h2>
        <p>Rekening yang berstatus aktif disertakan saat mengirim tagihan WhatsApp dan menjadi pilihan saat upload bukti bayar.</p>
    </div>
</div>

<div class="adm-split adm-split--stretch">
    <section class="adm-card">
        <div class="adm-card-head">
            <h3>Daftar Rekening</h3>
            <span class="adm-muted">{{ $bankAccounts->count() }} rekening</span>
        </div>

        @if($bankAccounts->isEmpty())
            <div class="adm-empty">Belum ada rekening bank tersimpan.</div>
        @else
            <div class="adm-table-scroll">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Bank &amp; Pemilik</th>
                            <th>No. Rekening</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bankAccounts as $bank)
                            <tr class="{{ $editingBank?->id === $bank->id ? 'adm-row-editing' : '' }}">
                                <td>
                                    <strong>{{ $bank->bank_name }}</strong>
                                    <div class="adm-muted">a.n. {{ $bank->account_name }}</div>
                                </td>
                                <td class="adm-num"><strong>{{ $bank->account_number }}</strong></td>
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
                                        <form action="{{ route('admin.bank-accounts.destroy', $bank) }}" method="POST" data-confirm="Hapus rekening {{ $bank->bank_name }}?" data-confirm-title="Hapus Rekening" data-confirm-cta="Ya, Hapus" data-confirm-tone="danger">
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
            <h3>{{ $isEditing ? 'Edit Rekening: ' . $editingBank->bank_name : 'Tambah Rekening Baru' }}</h3>
            @if($isEditing)
                <a href="{{ route('admin.bank-accounts.index') }}" class="adm-btn adm-btn--outline adm-btn--sm">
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
                    <label for="bank-name" class="adm-label">Nama Bank</label>
                    <input id="bank-name" type="text" name="bank_name" value="{{ old('bank_name', $editingBank?->bank_name) }}" required maxlength="80" placeholder="BCA / Mandiri / BNI" class="adm-input">
                </div>

                <div class="adm-field">
                    <label for="acc-num" class="adm-label">Nomor Rekening</label>
                    <input id="acc-num" type="text" name="account_number" value="{{ old('account_number', $editingBank?->account_number) }}" required maxlength="60" class="adm-input">
                </div>

                <div class="adm-field adm-col-full">
                    <label for="acc-name" class="adm-label">Atas Nama</label>
                    <input id="acc-name" type="text" name="account_name" value="{{ old('account_name', $editingBank?->account_name) }}" required maxlength="120" class="adm-input">
                </div>

                <div class="adm-field adm-col-full">
                    <span class="adm-label">Status Tampilan</span>
                    <label class="adm-checkbox adm-checkbox--box">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $editingBank ? $editingBank->is_active : true))>
                        <span>Aktif digunakan untuk transaksi</span>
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
                    <span>{{ $isEditing ? 'Simpan Perubahan' : 'Tambah Rekening' }}</span>
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
