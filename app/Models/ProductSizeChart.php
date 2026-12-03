<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductSizeChart extends Model
{
    protected $fillable = [
        'product_id',
        'cutting',
        'label',
        'length_cm',
        'width_cm',
        'shoulder_cm',
        'sleeve_cm',
        'notes',
        'sort_order',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
