@can('reports.view')
    <nav aria-label="Reportes" class="mb-4">
        @foreach(\Modules\Reports\Http\ReportNavigation::GROUPS as $key => $group)
            <a class="ui-nav-link inline-flex min-h-11 items-center rounded border border-slate-300 bg-white px-4 py-2" href="{{ $key === 'summary' ? route('reports.index') : route('reports.show', ['report' => $group['entry']]) }}" aria-label="{{ $group['label'] }}" title="{{ $group['label'] }}" aria-current="{{ request()->routeIs('reports.*') && \Modules\Reports\Http\ReportNavigation::group(request()->route('report') ?? 'summary') === $key ? 'page' : 'false' }}"><x-ui.icon :name="['summary' => 'summary', 'sales' => 'receipt', 'cash' => 'cash-register'][$key]" /><span class="ui-nav-label">{{ $group['label'] }}</span></a>
        @endforeach
    </nav>
@endcan
