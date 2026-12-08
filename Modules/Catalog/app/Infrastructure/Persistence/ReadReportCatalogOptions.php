<?php

namespace Modules\Catalog\Infrastructure\Persistence;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Modules\Core\Contracts\ReportFilterOptions;
use Modules\Users\Contracts\IdentityAccess;

final class ReadReportCatalogOptions implements ReportFilterOptions
{
    public function __construct(private readonly IdentityAccess $identities) {}

    public function names(string $actorId, array $fields): array
    {
        $tables = array_intersect_key(['product_id' => 'catalog_products', 'category_id' => 'catalog_categories'], array_flip($fields));
        if ($tables === []) {
            return [];
        }
        $actor = $this->identities->inspect($actorId);
        if (! $actor || ! $actor->isActive || $actor->mustChangePassword
            || array_diff(['reports.view', 'sales.view', 'cash.administrative.execute'], $actor->permissions) !== []) {
            throw new AuthorizationException;
        }
        $options = [];
        foreach ($tables as $field => $table) {
            // Nombres actuales, incluidos registros inactivos/eliminados; nunca cambia snapshots de ventas.
            $options[$field] = DB::table($table)->orderBy('name')->orderBy('id')->pluck('name', 'id')->all();
        }

        return $options;
    }
}
