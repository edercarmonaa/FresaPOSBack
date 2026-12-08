<?php

namespace Modules\Users\Infrastructure\Persistence;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Modules\Core\Contracts\ReportFilterOptions;
use Modules\Users\Contracts\IdentityAccess;

final class ReadReportEmployeeOptions implements ReportFilterOptions
{
    public function __construct(private readonly IdentityAccess $identities) {}

    public function names(string $actorId, array $fields): array
    {
        if (! in_array('employee_id', $fields, true)) {
            return [];
        }
        $actor = $this->identities->inspect($actorId);
        if (! $actor || ! $actor->isActive || $actor->mustChangePassword
            || array_diff(['reports.view', 'cash.administrative.execute'], $actor->permissions) !== []) {
            throw new AuthorizationException;
        }

        // Incluye usuarios inactivos y eliminados para consultar sus operaciones históricas.
        return ['employee_id' => DB::table('users')->orderBy('name')->orderBy('id')->pluck('name', 'id')->all()];
    }
}
