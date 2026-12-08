<?php

namespace Modules\Core\Contracts;

use InvalidArgumentException;

/** Agrupa conteos visibles sin convertir a float ni alterar identificadores. */
final class IntegerDisplay
{
    public static function format(string|int $value): string
    {
        if (preg_match('/\A(-?)([0-9]+)\z/', (string) $value, $parts) !== 1) {
            throw new InvalidArgumentException('Se requiere texto entero para presentar un conteo.');
        }
        $integer = ltrim($parts[2], '0') ?: '0';
        $grouped = preg_replace('/\B(?=(\d{3})+(?!\d))/', ',', $integer) ?? $integer;

        return ($parts[1] === '-' && $integer !== '0' ? '-' : '').$grouped;
    }
}
