<?php

namespace Modules\Reports\Application;

use Modules\Core\Contracts\ReportFilterOptions;
use Modules\Reports\Domain\ReportDefinition;

final class ReportFilterChoices
{
    /** @param iterable<ReportFilterOptions> $sources */
    public function __construct(private readonly QueryOperationalReports $reports, private readonly iterable $sources) {}

    /** @return array<string,array<string,string>> */
    public function read(string $actorId, string $report): array
    {
        $this->reports->authorize($actorId, report: $report);
        $fields = array_values(array_intersect(ReportDefinition::filters($report), ['employee_id', 'product_id', 'category_id']));
        $options = array_fill_keys($fields, []);
        foreach ($this->sources as $source) {
            foreach ($source->names($actorId, $fields) as $field => $names) {
                if (isset($options[$field])) {
                    $options[$field] += $names;
                }
            }
        }

        return $options;
    }
}
