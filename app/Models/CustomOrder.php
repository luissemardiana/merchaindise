<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomOrder extends Model
{
    protected $fillable = ['category_key', 'customer_name', 'whatsapp', 'quantity', 'details', 'status'];
}
