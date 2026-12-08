<?php

namespace Tests\Feature;

use InvalidArgumentException;
use Modules\Core\Contracts\DecimalDisplay;
use Modules\Core\Contracts\IntegerDisplay;
use Modules\Reports\Application\ReportPresentation;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class GroupedNumbersTest extends TestCase
{
    public static function counts(): array
    {
        return [['0', '0'], ['999', '999'], ['1000', '1,000'], ['1234567', '1,234,567'], ['-1234', '-1,234'],
            ['0001234', '1,234'], ['-000', '0'], ['123456789012345678901234567890', '123,456,789,012,345,678,901,234,567,890']];
    }

    #[DataProvider('counts')]
    public function test_integer_grouping_is_exact_and_does_not_add_decimals(string $raw, string $expected): void
    {
        $this->assertSame($expected, IntegerDisplay::format($raw));
    }

    public function test_integer_display_rejects_preformatted_or_decimal_input(): void
    {
        $this->expectException(InvalidArgumentException::class);
        IntegerDisplay::format('1,234.00');
    }

    public function test_report_money_counts_and_metrics_use_grouping_and_preserve_sign(): void
    {
        $this->assertSame('$1,234,567.90', ReportPresentation::value('1234567.8950', 'money', 'UTC'));
        $this->assertSame('-1,000.00', ReportPresentation::value('-999.9999', 'decimal', 'UTC'));
        $this->assertSame('12,345', ReportPresentation::value(12345, 'integer', 'UTC'));
        $this->assertSame('12,345', ReportPresentation::metric(12345));
        $this->assertSame('1,234.50', ReportPresentation::metric('1234.5000'));
    }

    public function test_ids_folios_and_capture_values_keep_their_original_format(): void
    {
        foreach (['202612080001', '01arz3ndektsv4rrffq69g5fav', 'Nombre 1234'] as $text) {
            $this->assertSame($text, ReportPresentation::value($text, 'text', 'UTC'));
        }
        $this->assertSame('1234567.90', DecimalDisplay::format('1234567.8950'));
        $this->assertSame('1,234,567.90', DecimalDisplay::format('1234567.8950', true));
    }
}
