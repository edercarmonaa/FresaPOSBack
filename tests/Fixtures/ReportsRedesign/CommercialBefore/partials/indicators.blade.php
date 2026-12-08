@php
    $primaryKeys = array_values(array_intersect(['confirmed_income', 'paid_sales', 'average_ticket', 'units_sold'], array_keys($data->totals)));
    $metricGroups = [
        'payments' => ['title'=>'Métodos de pago','icon'=>'receipt','keys'=>['cash_applied','card_applied','transfer_applied','other_applied','payments_total','reconciliation_difference']],
        'cash' => ['title'=>'Control y conciliación de caja','icon'=>'cash-register','keys'=>['closed_cash_sessions','closed_expected_cash','closed_counted_cash','closing_differences','sessions','closed_sessions','open_sessions','movements','manual_in','manual_out','manual_net']],
        'commercial' => ['title'=>'Actividad comercial','icon'=>'package','keys'=>['discounted_sales','zero_sales','counter_sales','table_sales','corrections','confirmed_corrections']],
        'financial' => ['title'=>'Información financiera','icon'=>'chart','keys'=>['subtotal_total','discounts_total','average_discount','gross_items_amount','additional_collected']],
    ];
    $knownKeys = $primaryKeys;
    foreach($metricGroups as &$metricGroup){
        $metricGroup['keys'] = array_values(array_diff(array_intersect($metricGroup['keys'],array_keys($data->totals)), $knownKeys));
        $knownKeys = [...$knownKeys,...$metricGroup['keys']];
    }
    unset($metricGroup);
    $extraKeys = array_values(array_diff(array_keys($data->totals),$knownKeys));
    if($extraKeys){$metricGroups['additional']=['title'=>'Otros indicadores','icon'=>'info','keys'=>$extraKeys];}
@endphp
@if($primaryKeys)
<section aria-label="Indicadores principales del conjunto filtrado" class="report-kpis">
    @foreach($primaryKeys as $key)
        <div class="report-kpi"><span class="report-kpi-icon"><x-ui.icon :name="match($key){'paid_sales'=>'receipt','units_sold'=>'package',default=>'chart'}" /></span><dl>@include('commercial_before::partials.metric')</dl></div>
    @endforeach
</section>
@endif
<div class="report-analysis-grid">
    @if($data->report==='summary')@include('commercial_before::partials.income-chart')@endif
    @foreach($metricGroups as $group=>$metricGroup)
        @if($metricGroup['keys'])
        <section class="ui-report-card report-metric-group report-group-{{ $group }}" aria-labelledby="report-group-{{ $group }}">
            <div class="report-section-heading"><h2 id="report-group-{{ $group }}">{{ $metricGroup['title'] }}</h2><x-ui.icon :name="$metricGroup['icon']" /></div>
            @if($group==='payments')<p class="report-help">Importes aplicados por método. Sin porcentajes ni comparación con cierres.</p>@endif
            @if($group==='cash' && $data->report==='summary')<p class="report-help">Cierres por fecha de cierre; cohorte independiente de las ventas filtradas.</p>@endif
            @php
                $barKeys = $group==='payments' ? ['cash_applied','card_applied','transfer_applied','other_applied'] : ($group==='cash' ? ['closed_expected_cash','closed_counted_cash'] : []);
                $barRows = [];
                foreach($barKeys as $barKey){
                    if(isset($data->totals[$barKey]) && preg_match('/\A[0-9]+\.[0-9]+\z/', (string)$data->totals[$barKey])){$barRows[]=['amount'=>(string)$data->totals[$barKey]];}
                }
                $barMax = $presentation::maximum($barRows,'amount');
            @endphp
            <dl class="report-metric-list">
            @foreach($metricGroup['keys'] as $key)
                @include('commercial_before::partials.metric', ['inList'=>true, 'comparisonMax'=>$barMax, 'comparisonValue'=>in_array($key,$barKeys,true) && isset($data->totals[$key]) && preg_match('/\A[0-9]+\.[0-9]+\z/', (string)$data->totals[$key]) ? $data->totals[$key] : null])
            @endforeach
            </dl>
        </section>
        @endif
    @endforeach
</div>
