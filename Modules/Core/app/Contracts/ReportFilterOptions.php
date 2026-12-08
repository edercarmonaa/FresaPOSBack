<?php

namespace Modules\Core\Contracts;

interface ReportFilterOptions
{
    /** @param list<string> $fields
     * @return array<string,array<string,string>> Campo => identificador => nombre visible.
     */
    public function names(string $actorId, array $fields): array;
}
