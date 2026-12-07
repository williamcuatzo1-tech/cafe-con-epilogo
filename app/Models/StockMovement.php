<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    public const REASONS = [
        'inventario_inicial'    => ['Inventario inicial', 'bg-gray-100 text-gray-600'],
        'alta'                  => ['Alta de producto', 'bg-cafe-100 text-cafe-700'],
        'venta'                 => ['Venta', 'bg-terracota-100 text-terracota-600'],
        'cancelacion'           => ['Pedido cancelado', 'bg-amber-100 text-amber-800'],
        'intercambio_apartado'  => ['Apartado por intercambio', 'bg-salvia-100 text-salvia-800'],
        'intercambio_cancelado' => ['Intercambio cancelado', 'bg-amber-100 text-amber-800'],
        'intercambio_recibido'  => ['Recibido por intercambio', 'bg-salvia-100 text-salvia-800'],
        'ajuste_manual'         => ['Ajuste manual', 'bg-oro-100 text-oro-600'],
    ];

    protected $fillable = [
        'product_type', 'product_id', 'product_name', 'change',
        'stock_after', 'reason', 'reference', 'note', 'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getReasonLabelAttribute(): string
    {
        return self::REASONS[$this->reason][0] ?? $this->reason;
    }

    public function getReasonColorAttribute(): string
    {
        return self::REASONS[$this->reason][1] ?? 'bg-gray-100 text-gray-600';
    }

    public function isBook(): bool
    {
        return $this->product_type === Book::class;
    }
}