@extends('layouts.app')
@php
    $reportPageTitle = match ($data->report) {
        'summary' => 'Resumen de operaciones',
        'sales' => 'Reporte de ventas',
        'products' => 'Productos más vendidos',
        'cash-sessions' => 'Sesiones de caja',
        default => \Modules\Reports\Domain\ReportDefinition::NAMES[$data->report] ?? 'Reportes',
    };
@endphp
@section('pageTitle', $reportPageTitle)
@section('mainClass', 'ui-report-page ui-report-admin-page'.(in_array($data->report,['sales','products','payments'],true)?' ui-report-commercial-page report-'.$data->report:'').(in_array($data->report,['cash-movements','cash-sessions','cash-reconciliations','discounts','corrections'],true)?' ui-report-cash-page report-'.$data->report:''))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ui/reports.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui/report-admin.css') }}">
    @if(in_array($data->report,['cash-movements','cash-sessions','cash-reconciliations','discounts','corrections'],true))<link rel="stylesheet" href="{{ asset('css/ui/report-cash.css') }}">@endif
@endpush
@push('scripts')
<script src="{{ asset('js/ui/report-filters.js') }}" defer></script>
@php
    $tableSorting = ['fields' => array_keys($data->columns), 'allowed' => \Modules\Reports\Domain\ReportDefinition::sorts($data->report), 'sort' => $data->filters['sort'] ?? '', 'direction' => $data->filters['direction'] ?? 'desc', 'filters' => [...$data->filters, 'per_page' => $data->perPage]];
@endphp
<script type="application/json" id="report-table-sorting">@json($tableSorting)</script>
@endpush
@section('content')
@php
    $presentation=\Modules\Reports\Application\ReportPresentation::class;
    $definitions=\Modules\Reports\Domain\ReportDefinition::class;
    $filters=$data->filters;
    $selectedPeriod=$selectedRange ?? $filters['range'] ?? 'custom';
    $filterFields=$definitions::filters($data->report);
    $commercial=in_array($data->report,['sales','products','payments'],true);
    $cashUi=in_array($data->report,['cash-movements','cash-sessions','cash-reconciliations','discounts','corrections'],true);
    $filterLabels=['cash_session_id'=>$cashUi?'ID de sesión de caja':($commercial?'Sesión de caja (ID)':'Sesión Cash (ID)')];
    $columnLabels=$commercial?['product_id'=>'ID del producto','cash_session_id'=>'Sesión de caja']:($cashUi?['cash_session_id'=>'Sesión de caja']:[]);
    $metricLabels=$commercial?['reconciliation_difference'=>'Diferencia de ventas menos pagos']:[];
    $paymentDistributionValid=$data->report==='payments' && isset($data->totals['payments_total']) && preg_match('/\A[0-9]+(?:\.[0-9]+)?\z/',(string)$data->totals['payments_total']) && trim((string)$data->totals['payments_total'],'0.')!=='' && !array_filter($data->items,fn($row)=>!isset($row['share'],$row['amount']) || !preg_match('/\A(?:[0-9]{1,2}(?:\.[0-9]+)?|100(?:\.0+)?)\z/',(string)$row['share']) || !preg_match('/\A[0-9]+(?:\.[0-9]+)?\z/',(string)$row['amount']));
    $selects=['sale_type'=>['counter'=>'Mostrador','table'=>'Mesa'],'payment_method'=>['cash'=>'Efectivo','card'=>'Tarjeta','transfer'=>'Transferencia','other'=>'Otro autorizado'],
        'discount_type'=>['fixed'=>'Fijo','percent'=>'Porcentaje'],'movement_type'=>['cash_in'=>'Entrada','cash_out'=>'Salida'],
        'state'=>match($data->report){'sales'=>['open'=>'Abierta','paused'=>'Pausada','cancelled'=>'Cancelada','closed'=>'Pagada'],'corrections'=>['active'=>'Activa','confirmed'=>'Confirmada','unchanged'=>'Sin cambios','discarded'=>'Descartada'],default=>['open'=>'Abierta','closed'=>'Cerrada']}];
    $selectLabels=['sale_type'=>'Tipo de venta','payment_method'=>'Tipo de pago','discount_type'=>'Descuento','movement_type'=>'Tipo de movimiento','state'=>'Estado'];
    foreach(['employee_id'=>'Empleado','product_id'=>'Producto','category_id'=>'Categoría'] as $field=>$label){
        $selectLabels[$field]=$label;
        $selects[$field]=$filterOptions[$field] ?? [];
        $selectedValue=$filters[$field] ?? '';
        if($selectedValue !== '' && !isset($selects[$field][$selectedValue])){
            $selects[$field][$selectedValue]=$label.' no disponible';
        }
    }
@endphp
@include('reports::partials.header')
@include('reports::tabs')
@include('reports::partials.filters')
@include('reports::partials.indicators')
<section class="ui-report-card rounded-xl border bg-white p-4" aria-labelledby="results-heading" @if($data->report==='payments') data-commercial-visual @endif><div class="flex flex-wrap justify-between gap-4 mb-4"><div><h2 id="results-heading" class="text-xl font-semibold">{{ $data->report==='payments'?'Métodos de pago de esta página':'Resultados' }}</h2><p class="text-sm text-slate-600">{{ \Modules\Core\Contracts\IntegerDisplay::format($data->total) }} filas en el conjunto filtrado. Los indicadores incluyen todas las páginas. @if($commercial || $cashUi)<span class="report-help report-scroll-hint"><x-ui.icon name="info" />Desplaza la tabla horizontalmente para consultar todas las columnas.</span>@endif</p>@if($data->report==='payments')<p class="report-help">Distribución mediante las participaciones recibidas del conjunto filtrado; solo filas de la página {{ $data->page }}. Una aplicación de pago no equivale a una venta.</p>@endif</div>
</div>
<div class="ui-report-table-scroll" role="region" aria-label="Resultados del reporte" tabindex="0"><table class="report-table"><caption class="sr-only">{{ $data->title }}</caption>@if($data->report==='sales')<colgroup>@foreach([8,10,7,8,10,7,7,7,6,9,6,7,8] as $width)<col style="width:{{ $width }}%">@endforeach</colgroup>@endif<thead><tr>@foreach($data->columns as $key=>[$label,$type])<th scope="col" class="{{ in_array($type,['money','integer','decimal'])?'money':'' }} {{ $cashUi?'cash-field-'.$key:'' }}">{{ $columnLabels[$key]??$label }}</th>@endforeach<th scope="col">Detalle autorizado</th></tr></thead><tbody>
@forelse($data->items as $item)<tr>@foreach($data->columns as $key=>[$label,$type])<td data-label="{{ $columnLabels[$key]??$label }}" class="{{ in_array($type,['money','integer','decimal'])?'money':'' }} {{ str_ends_with($key,'_id')?'identifier':'' }} {{ $cashUi?'cash-field-'.$key:'' }}">@if($cashUi)@include('reports::partials.cash-cell')@elseif($commercial)@include('reports::partials.commercial-cell')@else{{ $presentation::value($item[$key]??null,$type,$data->timezone) }}@endif</td>@endforeach
<td data-label="Detalle" class="report-links">@if(isset($item['sale_id']))<a href="{{ route('sales.pos',['sale'=>$item['sale_id']]) }}">Abrir venta</a>@elseif(isset($item['cash_session_id']))<a href="{{ route('cash.desk') }}">Abrir Cash</a>@else — @endif</td></tr>
@empty<tr><td colspan="{{ count($data->columns)+1 }}">@if($cashUi)@include('reports::partials.cash-empty')@elseif($commercial)@include('reports::partials.commercial-empty')@else No hay operaciones para los filtros elegidos. @endif</td></tr>@endforelse
</tbody></table></div>
@php($lastPage=max(1,intdiv($data->total+$data->perPage-1,$data->perPage)))<div class="report-table-footer"><label class="report-page-size">Filas por página<select class="ui-select" name="per_page" form="report-filters">@foreach([10,25,50,100] as $size)<option value="{{ $size }}" @selected($data->perPage===$size)>{{ $size }}</option>@endforeach</select></label><nav class="report-pager mt-5" aria-label="Paginación de reportes">@if($data->page>1)<a class="report-action ui-button ui-button--secondary" href="{{ route('reports.show',['report'=>$data->report,...$filters,'page'=>$data->page-1,'per_page'=>$data->perPage]) }}">Anterior</a>@endif<span>Página {{ \Modules\Core\Contracts\IntegerDisplay::format($data->page) }} de {{ \Modules\Core\Contracts\IntegerDisplay::format($lastPage) }}</span>@if($data->page<$lastPage)<a class="report-action ui-button ui-button--secondary" href="{{ route('reports.show',['report'=>$data->report,...$filters,'page'=>$data->page+1,'per_page'=>$data->perPage]) }}">Siguiente</a>@endif</nav></div></section>
<script>document.querySelectorAll('[data-report-range]').forEach(function(select){function sync(){select.form.querySelectorAll('[data-report-date]').forEach(function(input){input.disabled=select.value!=='custom';});}select.addEventListener('change',sync);sync();});document.querySelectorAll('.report-filters').forEach(function(form){form.addEventListener('submit',function(){form.querySelectorAll('input:not([type=date]),select:not([name=range])').forEach(function(input){if(input.value===''){input.disabled=true;}});});});</script>
@endsection
