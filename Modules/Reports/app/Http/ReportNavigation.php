<?php

namespace Modules\Reports\Http;

use InvalidArgumentException;

final class ReportNavigation
{
    public const GROUPS = [
        'summary' => ['label' => 'Resumen', 'entry' => 'summary', 'reports' => ['summary' => 'Resumen']],
        'sales' => ['label' => 'Ventas', 'entry' => 'sales', 'reports' => [
            'sales' => 'Ventas', 'products' => 'Productos más vendidos', 'payments' => 'Métodos de pago',
        ]],
        'cash' => ['label' => 'Caja', 'entry' => 'cash-movements', 'reports' => [
            'cash-movements' => 'Movimientos de efectivo', 'cash-sessions' => 'Sesiones Cash',
            'cash-reconciliations' => 'Arqueos y cierres', 'discounts' => 'Descuentos', 'corrections' => 'Correcciones',
        ]],
    ];

    public static function group(string $report): string
    {
        foreach (self::GROUPS as $key => $group) {
            if (isset($group['reports'][$report])) {
                return $key;
            }
        }

        throw new InvalidArgumentException('Reporte no disponible en la navegación.');
    }
}
