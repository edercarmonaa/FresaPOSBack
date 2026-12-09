<?php

namespace Tests\Fixtures\ReportsRedesign;

use Modules\Reports\Contracts\ReportData;
use Modules\Reports\Domain\ReportDefinition;

/** Escenarios ficticios de consulta; nunca se persisten en una base de datos. */
final class CashFixture
{
    public const REPORTS = ['cash-movements', 'cash-sessions', 'cash-reconciliations', 'discounts', 'corrections'];

    public const STATES = ['list', 'empty', 'active', 'partial', 'zero', 'positive', 'negative', 'unavailable', 'compensated', 'long', 'large', 'pdf-limit', 'pdf-overflow', 'xlsx-limit', 'xlsx-overflow', 'denied'];

    public static function make(string $report, string $state = 'list'): ReportData
    {
        $base = ReportFixture::make($report, $state);
        $totals = match ($report) {
            'cash-movements' => ['manual_in' => '2500.0000', 'manual_out' => '750.0000', 'manual_net' => '1750.0000', 'movements' => 12],
            'cash-sessions' => ['sessions' => 5, 'open_sessions' => 2, 'closed_sessions' => 3],
            'cash-reconciliations' => ['closed_expected_cash' => '10232.5000', 'closed_counted_cash' => '10207.5000', 'closing_differences' => '-25.0000', 'closed_cash_sessions' => 3],
            'discounts' => ['paid_sales' => 128, 'subtotal_total' => '19250.0000', 'confirmed_income' => '18432.5000', 'discounts_total' => '817.5000', 'average_ticket' => '144.0039', 'average_discount' => '40.8750', 'discounted_sales' => 20, 'zero_sales' => 2, 'counter_sales' => 96, 'table_sales' => 32],
            'corrections' => ['corrections' => 4, 'confirmed_corrections' => 2, 'additional_collected' => '175.0000'],
        };
        $items = [];
        $statuses = $report === 'corrections' ? ['active', 'confirmed', 'unchanged', 'discarded'] : ['open', 'closed'];
        foreach ($statuses as $index => $status) {
            $row = $base->items[0] ?? [];
            foreach ($base->columns as $key => [$label, $type]) {
                $row[$key] = match ($type) {
                    'datetime' => '2026-11-26T18:00:00Z', 'money' => '1200.5000', 'decimal' => '15.0000',
                    default => str_ends_with($key, '_id') ? '01ARZ3NDEKTSV4RRFFQ69G5FA'.($index + 1) : 'Dato histórico ficticio',
                };
            }
            $row = array_replace($row, ['employee' => 'Ana Carmona', 'opened_employee' => 'Luis Pérez', 'closed_employee' => 'Ana Carmona', 'authorizer' => 'Elena López', 'register_name' => 'Caja '.($index + 1), 'folio' => 'V-20261126-'.($index + 1), 'status' => $status, 'type' => $index === 0 ? 'cash_in' : 'cash_out', 'discount_type' => $index === 0 ? 'percent' : 'fixed', 'concept' => 'Reposición / referencia <img src=x onerror=bad()>', 'observation' => 'Registro histórico <script>bad()</script> sin edición.']);
            if (in_array($report, ['discounts', 'corrections'], true)) {
                $row['sale_id'] = '01ARZ3NDEKTSV4RRFFQ69G5FA'.($index + 1);
            }
            if ($report === 'cash-sessions' && $status === 'open') {
                foreach (['closed_at', 'closed_employee', 'expected_cash', 'counted_cash', 'difference'] as $key) {
                    $row[$key] = null;
                }
            }
            if ($report === 'corrections' && in_array($status, ['active', 'discarded'], true)) {
                $row['after_total'] = $row['difference'] = null;
            }
            if ($report === 'cash-reconciliations') {
                $row['difference'] = $index === 0 ? '-25.0000' : '0.0000';
            }
            $items[] = $row;
        }
        if (in_array($state, ['empty', 'zero'], true)) {
            $totals = array_map(fn ($value) => is_int($value) ? 0 : '0.0000', $totals);
            if ($report === 'discounts') {
                $totals['average_discount'] = $totals['average_ticket'] = null;
            }
            if ($state === 'empty') {
                $items = [];
            }
        }
        if ($state === 'unavailable') {
            $totals = array_map(fn () => null, $totals);
            foreach ($items as &$row) {
                foreach ($base->columns as $key => [$label, $type]) {
                    if (in_array($type, ['money', 'decimal'], true)) {
                        $row[$key] = null;
                    }
                }
            }
            unset($row);
        }
        if (in_array($state, ['positive', 'negative', 'compensated'], true)) {
            if ($report === 'cash-movements') {
                $totals['manual_net'] = ['positive' => '25.0000', 'negative' => '-25.0000', 'compensated' => '0.0000'][$state];
            }
            if ($report === 'cash-reconciliations') {
                $totals['closing_differences'] = ['positive' => '25.0000', 'negative' => '-25.0000', 'compensated' => '0.0000'][$state];
                $items[0]['difference'] = '-25.0000';
                $items[1]['difference'] = '25.0000';
            }
        }
        if ($state === 'long') {
            foreach ($items as &$row) {
                $row['concept'] = $row['observation'] = str_repeat('Observación histórica autorizada y referencia extensa. ', 20).'<img src=x onerror=bad()>';
            }
            unset($row);
        }
        if ($state === 'large') {
            $totals = array_map(fn ($value) => is_int($value) ? 123456 : ($value === null ? null : '123456789012.3400'), $totals);
        }
        $filters = $base->filters;
        if ($state === 'active') {
            foreach (ReportDefinition::filters($report) as $field) {
                $filters[$field] = ['employee_id' => 'qa-employee', 'payment_method' => 'cash', 'sale_type' => 'counter', 'product_id' => 'qa-product', 'category_id' => 'qa-category', 'cash_session_id' => '01arz3ndektsv4rrffq69g5fav', 'discount_type' => 'percent', 'movement_type' => 'cash_in', 'state' => $report === 'corrections' ? 'confirmed' : 'closed'][$field];
            }
        }

        return new ReportData(...array_replace(get_object_vars($base), ['totals' => $totals, 'items' => $items, 'filters' => $filters, 'total' => $state === 'empty' ? 0 : ($state === 'partial' ? 75 : $base->total), 'page' => $state === 'partial' ? 2 : 1]));
    }
}
