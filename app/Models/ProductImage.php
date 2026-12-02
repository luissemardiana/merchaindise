<?php

namespace App\Models;

use App\Models\Concerns\HasResolvedImageUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    use HasResolvedImageUrl;

    protected $fillable = ['product_id', 'image_url', 'alt_text', 'sort_order'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
