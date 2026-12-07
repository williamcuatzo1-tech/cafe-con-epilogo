<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title', 'author', 'genre', 'description', 'price',
        'stock', 'image', 'available_for_exchange', 'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'available_for_exchange' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function getDisplayNameAttribute(): string
    {
        return $this->title;
    }
}