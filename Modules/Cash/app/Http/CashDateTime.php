<?php

namespace Modules\Cash\Http;

use Carbon\CarbonImmutable;

final class CashDateTime
{
    public static function format(string $value): string
    {
        return CarbonImmutable::parse($value)->utc()->format('Y-m-d H:i:s');
    }
}
