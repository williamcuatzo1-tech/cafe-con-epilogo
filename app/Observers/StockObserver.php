<?php

namespace App\Observers;

use App\Models\StockMovement;
use App\Support\StockLog;
use Illuminate\Database\Eloquent\Model;

class StockObserver
{
    public function created(Model $product): void
    {
        $stock = (int) $product->stock;
        if ($stock !== 0) {
            $this->log($product, $stock, $stock, 'alta');
        } else {
            StockLog::pull();
        }
    }

    public function updated(Model $product): void
    {
        if (! $product->wasChanged('stock')) {
            return;
        }

        $old = (int) $product->getOriginal('stock');
        $new = (int) $product->stock;

        if ($old !== $new) {
            $this->log($product, $new - $old, $new, 'ajuste_manual');
        }
    }

    private function log(Model $product, int $change, int $after, string $defaultReason): void
    {
        $ctx = StockLog::pull();

        StockMovement::create([
            'product_type' => get_class($product),
            'product_id'   => $product->id,
            'product_name' => $product->display_name,
            'change'       => $change,
            'stock_after'  => $after,
            'reason'       => $ctx['reason'] ?? $defaultReason,
            'reference'    => $ctx['reference'],
            'note'         => $ctx['note'],
            'user_id'      => auth()->id(),
        ]);
    }
}