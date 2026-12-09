@php
    $mainFields = array_values(array_intersect(match($data->report){'sales'=>['employee_id','payment_method','state'],'products'=>['product_id','category_id'],default=>['employee_id','payment_method']}, $filterFields));
    $advancedFields = array_values(array_diff($filterFields, $mainFields));
    $advancedActive = array_filter($advancedFields, fn ($field) => ($filters[$field] ?? '') !== '');
    $activeFields = array_filter($filterFields, fn ($field) => ($filters[$field] ?? '') !== '');
@endphp
<section class="ui-report-card report-filter-card" aria-labelledby="filters-heading">
    <h2 id="filters-heading" class="sr-only">Filtros de {{ $data->title }}</h2>
    <form id="report-filters" method="get" action="{{ route('reports.show',['report'=>$data->report]) }}" class="report-filters">
        <div class="report-filter-main">
            <label>Período<select class="ui-select" name="range" data-report-range>@foreach(['today'=>'Hoy','yesterday'=>'Ayer','last_seven_days'=>'Últimos siete días','current_month'=>'Mes actual','previous_month'=>'Mes anterior','custom'=>'Personalizado'] as $value=>$label)<option value="{{ $value }}" @selected($value===$selectedPeriod)>{{ $label }}</option>@endforeach</select></label>
            @foreach($mainFields as $field)@include('cash_before::partials.filter-field')@endforeach
            <div class="report-filter-actions"><button class="report-action primary ui-button ui-button--primary" type="submit"><x-ui.icon name="search" />Consultar</button><a class="report-action ui-button ui-button--secondary" href="{{ route('reports.show',['report'=>$data->report]) }}">Limpiar</a></div>
        </div>
        <div class="report-date-fields">
            <label data-report-date-field @if($selectedPeriod!=='custom') hidden @endif>Desde<input class="ui-input" type="date" name="from" value="{{ $filters['from'] }}" data-report-date required @disabled($selectedPeriod!=='custom')></label>
            <label data-report-date-field @if($selectedPeriod!=='custom') hidden @endif>Hasta<input class="ui-input" type="date" name="until" value="{{ $filters['until'] }}" data-report-date required @disabled($selectedPeriod!=='custom')></label>
        </div>
        <details class="report-advanced" data-report-advanced @if($advancedActive || ($filters['sort']??'')!==$definitions::sorts($data->report)[0] || ($filters['direction']??'desc')!=='desc') open @endif>
            <summary><x-ui.icon name="settings" /><span>Filtros avanzados</span><span class="report-help">{{ count($advancedActive) ? count($advancedActive).' activos' : 'Opcionales' }}</span></summary>
            <div class="report-advanced-fields">
                @foreach($advancedFields as $field)@include('cash_before::partials.filter-field')@endforeach
                <label>Ordenar<select class="ui-select" name="sort">@foreach($definitions::sorts($data->report) as $sort)<option value="{{ $sort }}" @selected($sort===($filters['sort']??''))>{{ $columnLabels[$sort]??$data->columns[$sort][0]??$sort }}</option>@endforeach</select></label>
                <label>Dirección<select class="ui-select" name="direction"><option value="desc" @selected($filters['direction']==='desc')>Descendente</option><option value="asc" @selected($filters['direction']==='asc')>Ascendente</option></select></label>
            </div>
        </details>
    </form>
    @if($activeFields)
        <ul class="report-active-filters" aria-label="Filtros activos">@foreach($activeFields as $field)<li><span>{{ $selectLabels[$field]??$filterLabels[$field]??$field }}:</span> {{ $selects[$field][$filters[$field]]??$filters[$field] }}</li>@endforeach</ul>
    @endif
    <p class="report-help report-filter-help">Hasta 366 días. El tipo de pago incluye ventas que usaron ese método, también en pagos mixtos.</p>
    @if($commercial??false)<p class="report-draft" data-report-draft hidden role="status">Hay cambios sin consultar. Las exportaciones conservan los filtros del reporte aplicado.</p>@endif
</section>
