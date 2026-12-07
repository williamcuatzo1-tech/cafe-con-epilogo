<?php

namespace App\Services;

class CardValidator
{
    public static function luhn(string $number): bool
    {
        $sum = 0;
        $digits = array_reverse(str_split($number));

        foreach ($digits as $index => $digit) {
            $d = (int) $digit;
            if ($index % 2 === 1) {
                $d *= 2;
                if ($d > 9) {
                    $d -= 9;
                }
            }
            $sum += $d;
        }

        return $sum % 10 === 0;
    }
}