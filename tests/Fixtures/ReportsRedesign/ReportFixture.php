<?php

namespace Tests\Fixtures\ReportsRedesign;

use Modules\Reports\Contracts\ReportData;
use Tests\Fixtures\UI07D\FixtureData;

/** Datos ficticios, exclusivamente para comparación visual y regresión. */
final class ReportFixture
{
    public static function make(string $report = 'summary', string $state = 'list'): ReportData
    {
        $base = FixtureData::make($report, $state);
        $totals = $base->totals;
        $series = $base->series;
        if ($report === 'summary') {
            $totals = ['paid_sales' => 128, 'subtotal_total' => '19250.0000', 'confirmed_income' => '18432.5000',
                'discounts_total' => '817.5000', 'average_ticket' => '144.0039', 'average_discount' => '40.8750',
                'discounted_sales' => 20, 'zero_sales' => 2, 'counter_sales' => 96, 'table_sales' => 32,
                'units_sold' => 286, 'cash_applied' => '8232.5000', 'card_applied' => '7200.0000',
                'transfer_applied' => '2500.0000', 'other_applied' => '500.0000', 'closed_cash_sessions' => 4,
                'closed_expected_cash' => '10232.5000', 'closed_counted_cash' => '10207.5000', 'closing_differences' => '-25.0000'];
            $series = [];
            foreach (['2400.0000', '0.0000', '3050.5000', '1800.0000', '4200.0000', '2682.0000', '4300.0000'] as $index => $income) {
                $series[] = ['business_date' => '2026-11-'.(20 + $index), 'income' => $income, 'paid_sales' => 18, 'discounts' => '0.0000'];
            }
            if (in_array($state, ['empty', 'zero'], true)) {
                $totals = array_map(fn ($value) => is_int($value) ? 0 : '0.0000', $totals);
                if ($state === 'empty') {
                    $totals['average_ticket'] = $totals['average_discount'] = null;
                    $series = [];
                } else {
                    $totals['paid_sales'] = $totals['zero_sales'] = 1;
                    $series = [['business_date' => '2026-11-26', 'income' => '0.0000']];
                }
            }
            if ($state === 'positive') {
                $totals['closed_counted_cash'] = '10257.5000';
                $totals['closing_differences'] = '25.0000';
            }
            if ($state === 'unavailable') {
                $totals = array_map(fn () => null, $totals);
                $series = [];
            }
            if ($state === 'long') {
                $series = [];
                for ($index = 0; $index < 90; $index++) {
                    $series[] = ['business_date' => gmdate('Y-m-d', strtotime('2026-08-01 UTC') + $index * 86400), 'income' => '1234567.8900'];
                }
            }
        }
        $filters = $base->filters;
        if ($state === 'active') {
            $filters += ['employee_id' => 'qa-employee', 'payment_method' => 'cash', 'sale_type' => 'counter',
                'product_id' => 'qa-product', 'category_id' => 'qa-category', 'cash_session_id' => '01arz3ndektsv4rrffq69g5fav', 'discount_type' => 'percent'];
        }

        return new ReportData(...array_replace(get_object_vars($base), ['totals' => $totals, 'series' => $series, 'filters' => $filters]));
    }

    public static function choices(): array
    {
        return ['employee_id' => ['qa-employee' => 'Ana Carmona'], 'product_id' => ['qa-product' => 'Fresas con crema'], 'category_id' => ['qa-category' => 'Postres']];
    }
}
