<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $primaryKey = 'setting_key';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['setting_key', 'setting_value'];

    public static function getValue(string $key, string $fallback = ''): string
    {
        return static::query()->where('setting_key', $key)->value('setting_value') ?? $fallback;
    }
}
