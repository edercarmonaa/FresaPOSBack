@php
    $primaryKeys = array_values(array_intersect(match($data->report){'sales'=>['confirmed_income','paid_sales','average_ticket','discounts_total'],'products'=>['units_sold','gross_items_amount'],'payments'=>['confirmed_income','payments_total','reconciliation_difference','paid_sales'],'cash-movements'=>['manual_in','manual_out','manual_net','movements'],'cash-sessions'=>['sessions','open_sessions','closed_sessions'],'cash-reconciliations'=>['closed_expected_cash','closed_counted_cash','closing_differences','closed_cash_sessions'],'discounts'=>['discounts_total','discounted_sales','average_discount','zero_sales'],'corrections'=>['corrections','confirmed_corrections','additional_collected'],default=>['confirmed_income','paid_sales','average_ticket','units_sold']}, array_keys($data->totals)));
    $metricGroups = [
        'payments' => ['title'=>'Métodos de pago','icon'=>'receipt','keys'=>['cash_applied','card_applied','transfer_applied','other_applied','payments_total','reconciliation_difference']],
        'cash' => ['title'=>'Control y conciliación de caja','icon'=>'cash-register','keys'=>['closed_cash_sessions','closed_expected_cash','closed_counted_cash','closing_differences','sessions','closed_sessions','open_sessions','movements','manual_in','manual_out','manual_net']],
        'commercial' => ['title'=>'Actividad comercial','icon'=>'package','keys'=>['discounted_sales','zero_sales','counter_sales','table_sales','corrections','confirmed_corrections']],
        'financial' => ['title'=>'Información financiera','icon'=>'chart','keys'=>['subtotal_total','discounts_total','average_ticket','average_discount','gross_items_amount','additional_collected']],
    ];
    if(($cashUi??false) && $data->report==='discounts'){
        $metricGroups['financial']['title']='Contexto financiero del descuento';
        $metricGroups['financial']['keys']=['subtotal_total','confirmed_income','paid_sales','average_ticket'];
    }
    $knownKeys = $primaryKeys;
    foreach($metricGroups as &$metricGroup){
        $metricGroup['keys'] = array_values(array_diff(array_intersect($metricGroup['keys'],array_keys($data->totals)), $knownKeys));
        $knownKeys = [...$knownKeys,...$metricGroup['keys']];
    }
    unset($metricGroup);
    $extraKeys = array_values(array_diff(array_keys($data->totals),$knownKeys));
    if($extraKeys){$metricGroups['additional']=['title'=>'Otros indicadores','icon'=>'info','keys'=>$extraKeys];}
    $cashBars = ($cashUi??false) ? match($data->report){'cash-movements'=>['manual_in','manual_out'],'cash-sessions'=>['open_sessions','closed_sessions'],'cash-reconciliations'=>['closed_expected_cash','closed_counted_cash'],default=>[]} : [];
    $cashBarRows = [];
    foreach($cashBars as $barKey){if(isset($data->totals[$barKey]) && preg_match('/\A[0-9]+(?:\.[0-9]+)?\z/',(string)$data->totals[$barKey])){$cashBarRows[]=['amount'=>(string)$data->totals[$barKey]];}}
    $cashBarMax = $presentation::maximum($cashBarRows,'amount');
@endphp
@if($cashUi??false)<section class="report-cash-overview" aria-labelledby="cash-overview-heading"><div class="report-section-heading"><h2 id="cash-overview-heading">{{ match($data->report){'cash-movements'=>'Flujo manual de efectivo','cash-sessions'=>'Estado de los turnos','cash-reconciliations'=>'Conciliación de cierres','discounts'=>'Descuentos y autorizaciones',default=>'Trazabilidad de correcciones'} }}</h2><span class="report-help">Conjunto filtrado completo</span></div>@endif
@if($data->report==='products')<div class="report-product-overview">@endif
@if($data->report==='payments')<section class="report-payment-reconciliation" aria-labelledby="payment-reconciliation-title"><div class="report-section-heading"><div><h2 id="payment-reconciliation-title">Conciliación de ventas y pagos</h2><p class="report-help">Importes del conjunto filtrado. Las aplicaciones de pago no equivalen a ventas; una venta puede usar varios métodos.</p></div></div>@endif
@if($primaryKeys)
<section aria-label="Indicadores principales del conjunto filtrado" class="report-kpis">
    @foreach($primaryKeys as $key)
        <div class="report-kpi"><span class="report-kpi-icon"><x-ui.icon :name="match($key){'paid_sales'=>'receipt','units_sold'=>'package','manual_in'=>'arrow-down','manual_out'=>'arrow-up',default=>'chart'}" /></span><dl>@include('reports::partials.metric', ['comparisonMax'=>$cashBarMax,'comparisonValue'=>in_array($key,$cashBars,true) && isset($data->totals[$key]) && preg_match('/\A[0-9]+(?:\.[0-9]+)?\z/',(string)$data->totals[$key]) ? $data->totals[$key] : null])</dl></div>
    @endforeach
</section>
@endif
@if($cashUi??false)@include('reports::partials.cash-context')</section>@endif
@if($data->report==='payments')
    <p class="report-help report-reconciliation-note">@if(($data->totals['paid_sales']??null)===0)Sin operaciones pagadas en el conjunto. Estado neutral; una diferencia cero no acredita conciliaciones.@elseif(($data->totals['reconciliation_difference']??null)===null)Diferencia no disponible.@elseif(trim((string)$data->totals['reconciliation_difference'],'-0.')==='')Sin diferencia reportada. Este importe no clasifica ni certifica el origen de los pagos.@else Diferencia reportada que requiere revisión. No indica por sí sola faltante, sobrante ni error de caja. @endif</p>
    </section>
@endif
@if($data->report==='products')@include('reports::partials.product-visual') </div>@endif
<div class="report-analysis-grid">
    @if($data->report==='summary')@include('reports::partials.income-chart')@endif
    @foreach($metricGroups as $group=>$metricGroup)
        @if($metricGroup['keys'])
        <section class="ui-report-card report-metric-group report-group-{{ $group }}" aria-labelledby="report-group-{{ $group }}">
            <div class="report-section-heading"><h2 id="report-group-{{ $group }}">{{ $metricGroup['title'] }}</h2><x-ui.icon :name="$metricGroup['icon']" /></div>
            @if($group==='payments')<p class="report-help">Importes aplicados por método. Sin porcentajes ni comparación con cierres.</p>@endif
            @if($group==='cash' && $data->report==='summary')<p class="report-help">Cierres por fecha de cierre; cohorte independiente de las ventas filtradas.</p>@endif
            @if($group==='commercial' && ($commercial??false))<p class="report-help">Conteos independientes: descuentos pueden coincidir con mostrador o mesa.</p>@endif
            @php
                $barKeys = $group==='payments' ? ['cash_applied','card_applied','transfer_applied','other_applied'] : ($group==='cash' ? ['closed_expected_cash','closed_counted_cash'] : ($group==='commercial' && ($commercial??false) ? ['counter_sales','table_sales','discounted_sales'] : (($cashUi??false) && $data->report==='discounts' && $group==='financial' ? ['subtotal_total','confirmed_income'] : [])));
                $barRows = [];
                foreach($barKeys as $barKey){
                    if(isset($data->totals[$barKey]) && preg_match('/\A[0-9]+(?:\.[0-9]+)?\z/', (string)$data->totals[$barKey])){$barRows[]=['amount'=>(string)$data->totals[$barKey]];}
                }
                $barMax = $presentation::maximum($barRows,'amount');
            @endphp
            <dl class="report-metric-list">
            @foreach($metricGroup['keys'] as $key)
                @include('reports::partials.metric', ['inList'=>true, 'comparisonMax'=>$barMax, 'comparisonValue'=>in_array($key,$barKeys,true) && isset($data->totals[$key]) && preg_match('/\A[0-9]+(?:\.[0-9]+)?\z/', (string)$data->totals[$key]) ? $data->totals[$key] : null])
            @endforeach
            </dl>
        </section>
        @endif
    @endforeach
</div>
