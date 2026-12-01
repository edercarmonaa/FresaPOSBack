<?php

namespace Tests\Feature;

use InvalidArgumentException;
use Modules\Core\Contracts\DecimalDisplay;
use Modules\Reports\Application\ReportPresentation;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class DecimalDisplayTest extends TestCase
{
    public static function amounts(): array
    {
        return [
            ['0', '0.00'], ['12', '12.00'], ['12.3', '12.30'], ['12.3449', '12.34'],
            ['12.3450', '12.35'], ['9.9999', '10.00'], ['-12.3450', '-12.35'], ['-0.0049', '0.00'],
            ['-0.0050', '-0.01'], ['00012.3400', '12.34'], ['999999999999999.9999', '1000000000000000.00'],
            ['1234567890123456789012345678901234.1250', '1234567890123456789012345678901234.13'],
        ];
    }

    #[DataProvider('amounts')]
    public function test_rounding_is_exact_without_float_or_scaled_integer_overflow(string $raw, string $expected): void
    {
        $before = $raw;
        $this->assertSame($expected, DecimalDisplay::format($raw));
        $this->assertSame($before, $raw);
    }

    public function test_grouping_preserves_precision_and_sign(): void
    {
        $this->assertSame('1,234,567.90', DecimalDisplay::format('1234567.8950', true));
        $this->assertSame('-1,000.00', DecimalDisplay::format('-999.9999', true));
    }

    public function test_non_numeric_text_is_not_reinterpreted_as_a_quantity(): void
    {
        $this->expectException(InvalidArgumentException::class);
        DecimalDisplay::format('01ARZ3NDEKTSV4RRFFQ69G5FAV');
    }

    public function test_reports_format_decimal_metrics_and_keep_counts_and_null_semantics(): void
    {
        $this->assertSame('1.24', ReportPresentation::value('1.2350', 'decimal', 'UTC'));
        $this->assertSame('$1.24', ReportPresentation::value('1.2350', 'money', 'UTC'));
        $this->assertSame('1.24', ReportPresentation::metric('1.2350'));
        $this->assertSame('7', ReportPresentation::metric(7));
        $this->assertSame('No disponible', ReportPresentation::metric(null));
        $this->assertSame('—', ReportPresentation::value(null, 'money', 'UTC'));
    }
}
