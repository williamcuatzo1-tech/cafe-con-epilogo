<?php

namespace App\Support;

/**
 * Guarda el "motivo" del siguiente movimiento de stock
 * (venta, cancelación, intercambio...) para que el observador lo registre.
 */
class StockLog
{
    private static ?array $context = null;

    public static function context(string $reason, ?string $reference = null, ?string $note = null): void
    {
        self::$context = ['reason' => $reason, 'reference' => $reference, 'note' => $note];
    }

    public static function pull(): array
    {
        $ctx = self::$context ?? ['reason' => null, 'reference' => null, 'note' => null];
        self::$context = null;

        return $ctx;
    }
}