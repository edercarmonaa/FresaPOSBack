<?php

namespace Modules\Core\Contracts;

use Illuminate\Validation\ValidationException;

/** Validación de captura web; no convierte ni redondea lo que escribió el usuario. */
final class DecimalCapture
{
    public const PATTERN = '[0-9]{1,15}(\.[0-9]{1,2})?';

    public static function require(mixed $value, string $field, bool $nullable = false): void
    {
        if ($nullable && ($value === null || $value === '')) {
            return;
        }
        if (! is_string($value) || preg_match('/\A'.self::PATTERN.'\z/', $value) !== 1) {
            throw ValidationException::withMessages([$field => 'Usa un importe no negativo con punto y como máximo dos decimales.']);
        }
    }

    public static function payments(array $payments): void
    {
        foreach ($payments as $index => $payment) {
            self::require($payment['applied_amount'] ?? null, "payments.$index.applied_amount");
            self::require($payment['received_cash'] ?? null, "payments.$index.received_cash", true);
        }
    }
}
