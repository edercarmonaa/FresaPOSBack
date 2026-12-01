<?php

namespace Modules\Core\Contracts;

use InvalidArgumentException;

/** Presentación decimal exacta; no modifica el valor almacenado ni calcula totales. */
final class DecimalDisplay
{
    public static function format(string|int $value, bool $group = false): string
    {
        if (preg_match('/\A(-?)([0-9]+)(?:\.([0-9]+))?\z/', (string) $value, $parts) !== 1) {
            throw new InvalidArgumentException('Se requiere texto decimal para presentar una cantidad.');
        }
        $integer = ltrim($parts[2], '0') ?: '0';
        $fraction = str_pad($parts[3] ?? '', 3, '0');
        $digits = $integer.substr($fraction, 0, 2);
        if ((int) $fraction[2] >= 5) {
            $carry = 1;
            for ($index = strlen($digits) - 1; $index >= 0 && $carry; $index--) {
                $digit = (int) $digits[$index] + $carry;
                $digits[$index] = (string) ($digit % 10);
                $carry = intdiv($digit, 10);
            }
            if ($carry) {
                $digits = '1'.$digits;
            }
        }
        $integer = substr($digits, 0, -2);
        $fraction = substr($digits, -2);
        $negative = $parts[1] === '-' && trim($integer.$fraction, '0') !== '';
        if ($group) {
            $integer = preg_replace('/\B(?=(\d{3})+(?!\d))/', ',', $integer) ?? $integer;
        }

        return ($negative ? '-' : '').$integer.'.'.$fraction;
    }
}
