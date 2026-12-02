<?php

namespace Modules\Core\Contracts;

use Illuminate\Validation\ValidationException;

final class TableOrder
{
    public static function validate(string $sort, string $direction, array $allowed): void
    {
        if (! in_array($sort, $allowed, true) || ! in_array($direction, ['asc', 'desc'], true)) {
            throw ValidationException::withMessages(['sort' => 'Orden de tabla no permitido.']);
        }
    }

    public static function next(string $field, string $current, string $direction, array $allowed): array
    {
        self::validate($field, $direction, $allowed);

        return [$field, $field === $current && $direction === 'asc' ? 'desc' : 'asc'];
    }
}
