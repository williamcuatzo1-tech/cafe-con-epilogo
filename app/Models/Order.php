<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = [
        'pendiente'       => 'Pendiente de pago',
        'pagado'          => 'Pagado',
        'pagar_en_tienda' => 'Pagar en tienda',
        'entregado'       => 'Entregado',
        'cancelado'       => 'Cancelado',
    ];

    public const PREP = [
        'preparando' => 'Preparando',
        'listo'      => 'Listo para recoger',
    ];

    protected $fillable = [
        'order_number', 'user_id', 'total', 'status', 'payment_method',
        'card_last4', 'transaction_id', 'paid_at', 'notes',
        'prep_status', 'preparing_at', 'ready_at', 'delivered_at',
    ];

    protected $casts = [
        'total'        => 'decimal:2',
        'paid_at'      => 'datetime',
        'preparing_at' => 'datetime',
        'ready_at'     => 'datetime',
        'delivered_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                do {
                    $number = 'CE-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
                } while (static::where('order_number', $number)->exists());
                $order->order_number = $number;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['pagado', 'pagar_en_tienda']);
    }

    public function getStatusKeyAttribute(): string
    {
        return $this->isActive() && $this->prep_status ? $this->prep_status : $this->status;
    }

    public function getStatusLabelAttribute(): string
    {
        $key = $this->status_key;

        return self::PREP[$key] ?? self::STATUSES[$key] ?? $key;
    }
}