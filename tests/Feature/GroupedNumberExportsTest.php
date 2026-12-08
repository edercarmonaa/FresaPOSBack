<?php

namespace Tests\Feature;

use Modules\Reports\Contracts\ReportData;
use Modules\Reports\Infrastructure\ReportRenderer;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\Fixtures\UI05\ReportFixture;
use Tests\TestCase;

class GroupedNumberExportsTest extends TestCase
{
    private function data(): ReportData
    {
        $base = ReportFixture::make('products');
        $item = [...$base->items[0], 'quantity' => 12345, 'amount' => '1234567.8950', 'share' => '12.3456'];

        return new ReportData(...array_replace(get_object_vars($base), ['items' => [$item], 'total' => 1,
            'totals' => ['units_sold' => 12345, 'gross_items_amount' => '1234567.8950']]));
    }

    public function test_pdf_view_groups_money_and_counts_and_the_real_pdf_is_generated(): void
    {
        $data = $this->data();
        $html = view('reports::pdf', ['data' => $data])->render();
        $this->assertStringContainsString('$1,234,567.90', $html);
        $this->assertStringContainsString('12,345', $html);
        $this->assertStringContainsString($data->items[0]['product_id'], $html);
        $file = app(ReportRenderer::class)->render($data, 'pdf');
        $this->assertStringStartsWith('%PDF-', $file->contents);
        file_put_contents(base_path('.tools/thousands-sample.pdf'), $file->contents);
        $this->assertSame('1234567.8950', $data->items[0]['amount']);
    }

    public function test_excel_keeps_numeric_cells_and_uses_grouping_only_in_number_formats(): void
    {
        $data = $this->data();
        $file = app(ReportRenderer::class)->render($data, 'xlsx');
        $path = base_path('.tools/thousands-sample.xlsx');
        file_put_contents($path, $file->contents);
        $book = IOFactory::load($path);
        $found = [];
        try {
            foreach ($book->getActiveSheet()->getRowIterator() as $row) {
                foreach ($row->getCellIterator() as $cell) {
                    if ($cell->getDataType() !== DataType::TYPE_NUMERIC) {
                        continue;
                    }
                    if ((string) $cell->getValue() === '12345') {
                        $this->assertSame('12,345', $cell->getFormattedValue());
                        $found['count'] = true;
                    } elseif ((string) $cell->getValue() === '1234567.895') {
                        $this->assertSame('$1,234,567.90', $cell->getFormattedValue());
                        $found['money'] = true;
                    } elseif ((string) $cell->getValue() === '12.3456') {
                        $this->assertSame('#,##0.00', $cell->getStyle()->getNumberFormat()->getFormatCode());
                        $this->assertSame('12.35', $cell->getFormattedValue());
                        $found['decimal'] = true;
                    }
                }
            }
            $this->assertSame(['count', 'money', 'decimal'], array_keys($found));
        } finally {
            $book->disconnectWorksheets();
        }
    }
}
