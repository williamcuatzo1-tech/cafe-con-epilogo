<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_type', 'product_id', 'product_name',
        'unit_price', 'quantity', 'subtotal', 'options',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal'   => 'decimal:2',
        'options'    => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->morphTo();
    }

    public function getOptionsTextAttribute(): string
    {
        return implode(' · ', $this->options ?? []);
    }
}