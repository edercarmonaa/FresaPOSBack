<?php

namespace Modules\Audit\Http;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Modules\Core\Contracts\EmployeeNames;

final class ActivityController
{
    public function __invoke(EmployeeNames $labels): View
    {
        $page = DB::table('audit_security_events')->orderByDesc('occurred_at')->orderByDesc('id')
            ->paginate(30, ['occurred_at', 'event_type', 'actor_id', 'subject_id', 'client', 'result']);
        $ids = $page->getCollection()->flatMap(fn ($row) => [$row->actor_id, $row->subject_id])->filter()->unique()->values()->all();

        return view('audit::activity', ['page' => $page, 'names' => $labels->names($ids)]);
    }
}
