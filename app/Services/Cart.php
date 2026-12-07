<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Coffee;
use Illuminate\Support\Collection;

class Cart
{
    private const KEY = 'cart';

    public static function items(): array
    {
        return session(self::KEY, []);
    }

    public static function find(string $type, int $id)
    {
        return match ($type) {
            'book'   => Book::find($id),
            'coffee' => Coffee::find($id),
            default  => null,
        };
    }

    public static function add(string $type, int $id, int $qty = 1, array $options = []): bool
    {
        $product = self::find($type, $id);
        if (! $product || ! $product->is_active || (int) $product->stock < 1) {
            return false;
        }

        $opts = $type === 'coffee' ? DrinkOptions::normalize($options) : [];
        $key = "$type-$id" . ($opts ? '-' . DrinkOptions::hash($opts) : '');

        $items = self::items();
        $current = $items[$key]['quantity'] ?? 0;

        $items[$key] = [
            'type'     => $type,
            'id'       => $id,
            'quantity' => min($current + $qty, (int) $product->stock),
            'options'  => $opts,
        ];

        session([self::KEY => $items]);

        return true;
    }

    public static function update(string $key, int $qty): void
    {
        $items = self::items();
        if (! isset($items[$key])) {
            return;
        }
        if ($qty < 1) {
            self::remove($key);
            return;
        }
        $product = self::find($items[$key]['type'], $items[$key]['id']);
        $items[$key]['quantity'] = min($qty, (int) ($product->stock ?? 0));
        session([self::KEY => $items]);
    }

    public static function remove(string $key): void
    {
        $items = self::items();
        unset($items[$key]);
        session([self::KEY => $items]);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    public static function count(): int
    {
        return array_sum(array_column(self::items(), 'quantity'));
    }

    public static function detailed(): Collection
    {
        return collect(self::items())->map(function ($item, $key) {
            $product = self::find($item['type'], $item['id']);
            if (! $product) {
                return null;
            }

            $opts = $item['options'] ?? [];
            $labels = DrinkOptions::labels($opts);
            $price = (float) $product->price + DrinkOptions::price($opts);

            return (object) [
                'key'           => $key,
                'type'          => $item['type'],
                'product'       => $product,
                'name'          => $product->display_name,
                'options'       => $opts,
                'option_labels' => $labels,
                'options_text'  => implode(' · ', $labels),
                'price'         => $price,
                'quantity'      => (int) $item['quantity'],
                'subtotal'      => $price * (int) $item['quantity'],
            ];
        })->filter()->values();
    }
}