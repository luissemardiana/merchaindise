<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'category_name',
        'unit_price',
        'quantity',
        'selected_size_code',
        'selected_size_name',
        'selected_variant',
        'selected_motif',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function resolvedThumbnailUrl(): string
    {
        $firstImage = $this->product?->images?->first();
        if ($firstImage && $firstImage->resolved_url) {
            return $firstImage->resolved_url;
        }

        return match ($this->product?->slug) {
            'varsity-triwear-26' => asset('assets/images/jaket-mba-overview.png'),
            'baju-korsa' => asset('assets/images/baju-korsa-overview.jpg'),
            'batik-akademia' => asset('assets/images/batik-couple.png'),
            'identity-heavy-tee' => asset('assets/images/kaos-mba-studio.jpg'),
            'work-jacket-arunika' => asset('assets/images/work-jacket-arunika-studio.jpg'),
            default => asset('assets/images/custom-apparel.png'),
        };
    }
}
