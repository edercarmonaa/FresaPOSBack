<?php

namespace Tests\Fixtures\ReportsRedesign;

use Modules\Reports\Contracts\ReportData;
use Modules\Reports\Domain\ReportDefinition;

/** Información ficticia reproducible; nunca se persiste ni consulta catálogo. */
final class CommercialFixture
{
    public static function make(string $report, string $state = 'list'): ReportData
    {
        $base = ReportFixture::make($report, $state);
        $totals = ['paid_sales' => 12, 'subtotal_total' => '2500.0000', 'confirmed_income' => '2400.0000', 'discounts_total' => '100.0000',
            'average_ticket' => '200.0000', 'average_discount' => '25.0000', 'discounted_sales' => 4, 'zero_sales' => 1, 'counter_sales' => 8, 'table_sales' => 4];
        $items = match ($report) {
            'products' => [
                ['product_name' => 'Fresas con crema · nombre histórico', 'product_id' => '01arz3ndektsv4rrffq69g5fav', 'category_name' => 'Postres históricos', 'quantity' => 16, 'amount' => '1600.0000', 'share' => '64.0000'],
                ['product_name' => 'Producto retirado <img src=x onerror=bad()>', 'product_id' => '01arz3ndektsv4rrffq69g5faw', 'category_name' => 'Categoría renombrada <script>bad()</script>', 'quantity' => 10, 'amount' => '900.0000', 'share' => '36.0000'],
            ],
            'payments' => [
                ['method' => 'cash', 'operations' => 8, 'amount' => '1440.0000', 'share' => '60.0000'],
                ['method' => 'card', 'operations' => 6, 'amount' => '720.0000', 'share' => '30.0000'],
                ['method' => 'voucher <script>bad()</script>', 'operations' => 2, 'amount' => '240.0000', 'share' => '10.0000'],
            ],
            default => array_map(fn ($state, $index) => [...($base->items[0] ?? ReportFixture::make($report)->items[0]), 'folio' => '20261208'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT), 'status' => $state,
                'type' => $index % 2 ? 'table' : 'counter', 'employee' => 'Ana <script>bad()</script>', 'table_name' => $index % 2 ? 'Mesa actual' : null,
                'sale_id' => 'qa-sale-'.$index], ['closed', 'open', 'paused', 'cancelled'], array_keys(['closed', 'open', 'paused', 'cancelled'])),
        };
        if ($report === 'products') {
            $totals = ['units_sold' => 26, 'gross_items_amount' => '2500.0000'];
        } elseif ($report === 'payments') {
            $totals += ['payments_total' => '2400.0000', 'reconciliation_difference' => '0.0000'];
        }
        $total = count($items);
        $page = 1;
        if ($state === 'partial') {
            $total = 75;
            $page = 2;
        }
        if ($state === 'empty') {
            $items = [];
            $total = 0;
        }
        if (in_array($state, ['zero', 'empty'], true)) {
            $totals = array_map(fn ($value) => is_int($value) ? 0 : '0.0000', $totals);
            $totals['average_ticket'] = $totals['average_discount'] = null;
            if ($report === 'products') {
                unset($totals['average_ticket'], $totals['average_discount']);
            }
            foreach ($items as &$item) {
                foreach (['amount', 'share'] as $key) {
                    if (array_key_exists($key, $item)) {
                        $item[$key] = $key === 'share' ? null : '0.0000';
                    }
                }
            }
            unset($item);
        }
        if (in_array($state, ['negative', 'positive'], true) && $report === 'payments') {
            $totals['reconciliation_difference'] = $state === 'negative' ? '-590.0000' : '590.0000';
        }
        if ($state === 'unavailable') {
            $totals = array_map(fn () => null, $totals);
        }
        if ($state === 'invalid-share') {
            $items[0]['share'] = '-2.0000';
            $items[1]['share'] = '125.0000';
        }
        if ($state === 'large') {
            foreach ($totals as &$value) {
                $value = is_int($value) ? 123456 : '123456789.1234';
            }
            unset($value);
        }
        if (in_array($state, ['pdf-limit', 'pdf-overflow', 'xlsx-limit', 'xlsx-overflow'], true)) {
            $total = ['pdf-limit' => 300, 'pdf-overflow' => 301, 'xlsx-limit' => 1000, 'xlsx-overflow' => 1001][$state];
        }

        return new ReportData(...array_replace(get_object_vars($base), ['totals' => $totals, 'items' => $items, 'columns' => ReportDefinition::columns($report), 'total' => $total, 'page' => $page]));
    }
}
