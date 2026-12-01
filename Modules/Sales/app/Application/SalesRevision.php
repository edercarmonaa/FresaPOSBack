<?php

namespace Modules\Sales\Application;

use Modules\Sales\Contracts\DiningTableSnapshot;
use Modules\Sales\Contracts\SaleSnapshot;
use Modules\Sales\Domain\SalesConflict;

final class SalesRevision
{
    // Token opaco de contenido, no contador persistido ni rowversion. Incluye líneas
    // e historia; una repetición con el estado anterior falla sin repetir el cambio.
    public static function of(SaleSnapshot|DiningTableSnapshot $snapshot): string
    {
        $data = json_decode(json_encode($snapshot, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);
        if ($snapshot instanceof SaleSnapshot) {
            if ($snapshot->sale->monetaryScale === 4) {
                // La incorporación de la política no invalida tokens históricos.
                unset($data['sale']['monetaryScale']);
            }
            // Preservar revisiones/recibos anteriores cuando no hay nueva evidencia de motivo.
            if ($data['sale']['reasonSnapshot'] === null) {
                unset($data['sale']['reasonSnapshot']);
            }
            if ($data['sale']['discountAuthorization'] === null) {
                unset($data['sale']['discountAuthorization']);
            }
            foreach ($data['items'] as &$item) {
                if ($item['reasonSnapshot'] === null) {
                    unset($item['reasonSnapshot']);
                }
            }
            unset($item);
        }

        return hash_hmac('sha256', json_encode($data, JSON_THROW_ON_ERROR), (string) config('app.key'));
    }

    public static function requireCurrent(SaleSnapshot|DiningTableSnapshot $snapshot, ?string $expected): void
    {
        if ($expected === null || ! hash_equals('"'.self::of($snapshot).'"', $expected)) {
            throw new SalesConflict('Actualiza el recurso y envía su revisión vigente mediante If-Match.');
        }
    }
}
