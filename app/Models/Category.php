<?php

namespace App\Models;

use App\Models\Concerns\HasResolvedImageUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasResolvedImageUrl;

    protected $fillable = ['slug', 'name', 'description', 'image_url'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
