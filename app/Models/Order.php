<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'checkout_transaction_id',
        'order_number',
        'category_key',
        'customer_id',
        'total',
        'payment_status',
        'production_status',
        'customer_note',
        'admin_confirmed_at',
        'payment_expired_at',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'admin_confirmed_at' => 'datetime',
            'payment_expired_at' => 'datetime',
        ];
    }

    public function checkoutTransaction(): BelongsTo
    {
        return $this->belongsTo(CheckoutTransaction::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
