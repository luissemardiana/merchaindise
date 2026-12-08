@extends('admin.layouts.app')

@section('title', 'Pengaturan Situs')

@section('content')
<div class="adm-page-head">
    <div>
        <h2>Pengaturan Situs</h2>
        <p>Ubah kontak WhatsApp admin, tautan media sosial, dan konfigurasi storefront.</p>
    </div>
</div>

<div class="adm-split">
    <section class="adm-card">
        <div class="adm-card-head">
            <h3>Pengaturan Aktif</h3>
            <span class="adm-muted">{{ $settings->count() }} key</span>
        </div>

        @if($settings->isEmpty())
            <div class="adm-empty">Belum ada pengaturan tersimpan.</div>
        @else
            <form action="{{ route('admin.settings.update') }}" method="POST" class="adm-form-stack">
                @csrf
                @method('PUT')

                <div class="adm-form-grid">
                    @foreach($settings as $setting)
                        @php
                            $friendlyLabel = match ($setting->setting_key) {
                                'whatsapp_number' => 'Nomor WhatsApp Admin',
                                'instagram_url' => 'URL Instagram',
                                default => ucwords(str_replace('_', ' ', $setting->setting_key)),
                            };
                            $hintText = match ($setting->setting_key) {
                                'whatsapp_number' => 'Gunakan format internasional tanpa tanda + (contoh: 6285600604388).',
                                'instagram_url' => 'Tautan lengkap profil Instagram toko.',
                                default => null,
                            };
                        @endphp
                        <div class="adm-setting-row">
                            <div class="adm-label-row">
                                <label for="set-{{ $setting->setting_key }}" class="adm-label">{{ $friendlyLabel }}</label>
                                <span class="adm-setting-key">{{ $setting->setting_key }}</span>
                            </div>
                            <input
                                id="set-{{ $setting->setting_key }}"
                                type="text"
                                name="settings[{{ $setting->setting_key }}]"
                                value="{{ old('settings.' . $setting->setting_key, $setting->setting_value) }}"
                                class="adm-input"
                            >
                            @if($hintText)
                                <p class="adm-hint">{{ $hintText }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="adm-form-actions">
                    <button type="submit" class="adm-btn">
                        <x-admin-icon name="save" />
                        <span>Simpan Semua Pengaturan</span>
                    </button>
                </div>
            </form>
        @endif
    </section>

    <div class="adm-col-stack adm-sticky-card">
        <section class="adm-card">
            <div class="adm-card-head">
                <h3>Tambah Key Baru</h3>
            </div>

            <form action="{{ route('admin.settings.store') }}" method="POST" class="adm-form-stack">
                @csrf
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label for="new-key" class="adm-label">Key Pengaturan</label>
                        <input id="new-key" type="text" name="setting_key" value="{{ old('setting_key') }}" required maxlength="80" placeholder="contoh: office_address" class="adm-input">
                        <p class="adm-hint">Hanya huruf kecil, angka, dan underscore (_).</p>
                    </div>
                    <div class="adm-field">
                        <label for="new-val" class="adm-label">Nilai</label>
                        <textarea id="new-val" name="setting_value" rows="3" required class="adm-textarea">{{ old('setting_value') }}</textarea>
                    </div>
                </div>

                <div class="adm-form-actions">
                    <button type="submit" class="adm-btn adm-btn--ink adm-btn--block">
                        <x-admin-icon name="plus" />
                        <span>Simpan Key</span>
                    </button>
                </div>
            </form>
        </section>

        @if($settings->isNotEmpty())
            <section class="adm-card">
                <div class="adm-card-head">
                    <h3>Hapus Pengaturan</h3>
                </div>
                <div class="adm-repeater-list">
                    @foreach($settings as $setting)
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding:10px 12px;background:var(--adm-bg);border:1px solid var(--adm-border);border-radius:11px;">
                            <span class="adm-setting-key">{{ $setting->setting_key }}</span>
                            <form action="{{ route('admin.settings.destroy', $setting->setting_key) }}" method="POST" data-confirm="Hapus pengaturan {{ $setting->setting_key }}?" data-confirm-title="Hapus Pengaturan" data-confirm-cta="Ya, Hapus" data-confirm-tone="danger">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">
                                    <x-admin-icon name="trash" />
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
@endsection
