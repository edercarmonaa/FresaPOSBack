<?php

namespace Modules\Users\Contracts;

use Modules\Core\Contracts\EmployeeNames;

interface IdentityLabels extends EmployeeNames
{
    /** @return array<string,string> Nombres disponibles de identidades, no nombres congelados. */
    public function names(array $ids): array;
}
