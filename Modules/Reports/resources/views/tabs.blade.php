@php
    $reportGroup = \Modules\Reports\Http\ReportNavigation::GROUPS[\Modules\Reports\Http\ReportNavigation::group($data->report)];
@endphp
@if(count($reportGroup['reports']) > 1)
    <nav class="report-nav ui-report-tabs mb-6" aria-label="Reportes de {{ $reportGroup['label'] }}">
        @foreach($reportGroup['reports'] as $key => $name)
            <a href="{{ route('reports.show', ['report' => $key, 'range' => 'custom', 'from' => $data->filters['from'], 'until' => $data->filters['until']]) }}" @if($key === $data->report) aria-current="page" @endif>{{ $key === 'cash-sessions' ? 'Sesiones de caja' : $name }}</a>
        @endforeach
    </nav>
@endif
