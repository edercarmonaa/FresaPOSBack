<?php

namespace Modules\Core\Contracts;

interface EmployeeNames
{
    /** @return array<string,string> */
    public function names(array $ids): array;
}
