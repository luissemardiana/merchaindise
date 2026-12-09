<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    public const TYPE_BANK = 'bank';

    public const TYPE_QRIS = 'qris';

    protected $fillable = [
        'payment_type',
        'bank_name',
        'account_name',
        'account_number',
        'qris_image_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeOrderedForDisplay(Builder $query): Builder
    {
        return $query->orderBy('payment_type')->orderBy('bank_name');
    }

    public function isQris(): bool
    {
        return ($this->payment_type ?: self::TYPE_BANK) === self::TYPE_QRIS;
    }

    public function getQrisImageUrlAttribute(): ?string
    {
        if (! $this->qris_image_path) {
            return null;
        }

        if (
            str_starts_with($this->qris_image_path, 'http://') ||
            str_starts_with($this->qris_image_path, 'https://') ||
            str_starts_with($this->qris_image_path, '/')
        ) {
            return $this->qris_image_path;
        }

        return asset('storage/' . ltrim($this->qris_image_path, '/'));
    }

    public function publicQrisUrl(): ?string
    {
        if (! $this->isQris() || ! $this->qris_image_path) {
            return null;
        }

        return route('qris.show', $this);
    }

    public function qrisDownloadFilename(): string
    {
        $ext = strtolower((string) pathinfo((string) $this->qris_image_path, PATHINFO_EXTENSION));
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $ext = 'png';
        }

        $base = \Illuminate\Support\Str::slug($this->bank_name . '-' . $this->account_name) ?: 'qris-mbauniform';

        return "{$base}.{$ext}";
    }

    public function displayLabel(): string
    {
        if ($this->isQris()) {
            $suffix = filled($this->account_number) ? " · NMID {$this->account_number}" : '';

            return "{$this->bank_name} - {$this->account_name}{$suffix}";
        }

        return "{$this->bank_name} - {$this->account_number} (a.n. {$this->account_name})";
    }

    public function shortLabel(): string
    {
        if ($this->isQris()) {
            return "{$this->bank_name} ({$this->account_name})";
        }

        return "{$this->bank_name} - {$this->account_number}";
    }
}
