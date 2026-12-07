<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BookExchange extends Model
{
    public const STATUSES = [
        'solicitado'     => 'Solicitado',
        'libro_recibido' => 'Libro recibido en tienda',
        'completado'     => 'Intercambio completado',
        'cancelado'      => 'Cancelado',
    ];

    protected $fillable = [
        'exchange_number', 'user_id', 'offered_title', 'offered_author',
        'offered_condition', 'requested_book_id', 'status', 'admin_notes',
        'received_at', 'completed_at',
    ];

    protected $casts = [
        'received_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (BookExchange $ex) {
            if (empty($ex->exchange_number)) {
                do {
                    $number = 'IX-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
                } while (static::where('exchange_number', $number)->exists());
                $ex->exchange_number = $number;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function requestedBook()
    {
        return $this->belongsTo(Book::class, 'requested_book_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}