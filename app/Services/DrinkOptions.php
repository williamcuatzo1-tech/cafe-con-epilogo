<?php

namespace App\Services;

class DrinkOptions
{
    public static function config(): array
    {
        return config('drinks');
    }

    public static function normalize(array $in): array
    {
        $c = self::config();
        $pick = fn ($group, $value, $default) => array_key_exists((string) $value, $c[$group]) ? (string) $value : $default;

        $extras = array_values(array_unique(array_filter(
            (array) ($in['extras'] ?? []),
            fn ($e) => array_key_exists((string) $e, $c['extras'])
        )));
        sort($extras);

        return [
            'size'   => $pick('sizes', $in['size'] ?? null, 'chico'),
            'temp'   => $pick('temperatures', $in['temp'] ?? null, 'caliente'),
            'milk'   => $pick('milks', $in['milk'] ?? null, 'entera'),
            'sugar'  => $pick('sugar', $in['sugar'] ?? null, 'normal'),
            'extras' => $extras,
        ];
    }

    public static function price(array $o): float
    {
        if (! $o) {
            return 0;
        }
        $c = self::config();
        $p = $c['sizes'][$o['size']]['price'] + $c['temperatures'][$o['temp']]['price'] + $c['milks'][$o['milk']]['price'];
        foreach ($o['extras'] as $e) {
            $p += $c['extras'][$e]['price'];
        }

        return (float) $p;
    }

    public static function labels(array $o): array
    {
        if (! $o) {
            return [];
        }
        $c = self::config();
        $labels = [
            $c['sizes'][$o['size']]['label'] . ' (' . $c['sizes'][$o['size']]['detail'] . ')',
            $c['temperatures'][$o['temp']]['label'],
            $o['milk'] === 'sin_leche' ? 'Sin leche' : 'Leche ' . mb_strtolower($c['milks'][$o['milk']]['label']),
            $c['sugar'][$o['sugar']],
        ];
        foreach ($o['extras'] as $e) {
            $labels[] = '+ ' . $c['extras'][$e]['label'];
        }

        return $labels;
    }

    public static function hash(array $o): string
    {
        return substr(md5(json_encode($o)), 0, 8);
    }
}