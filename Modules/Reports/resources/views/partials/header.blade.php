<header class="ui-report-heading report-header">
    <div>
        <p class="report-eyebrow">Reportes / {{ \Modules\Reports\Http\ReportNavigation::GROUPS[\Modules\Reports\Http\ReportNavigation::group($data->report)]['label'] }}</p>
        <h1 class="ui-report-title">{{ $data->report === 'summary' ? 'Resumen de operaciones' : ($data->report === 'products' ? 'Productos más vendidos' : ($data->report === 'cash-sessions' ? 'Sesiones de caja' : $data->title)) }}</h1>
        @if($cashUi??false)<p class="report-description">{{ match($data->report){'cash-movements'=>'Entradas y salidas manuales; flujo separado de las ventas.','cash-sessions'=>'Aperturas, responsables y cierres de cada turno.','cash-reconciliations'=>'Instantáneas de cierres confirmados y diferencias firmadas.','discounts'=>'Descuentos confirmados y trazabilidad de sus autorizaciones.',default=>'Correcciones de operaciones originales y cambios confirmados.'} }}</p>@endif
        @if($commercial??false)<p class="report-description">{{ match($data->report){'sales'=>'Operaciones comerciales y sus importes confirmados.','products'=>'Unidades e importe bruto de productos; conserva nombres y categorías históricos.',default=>'Importes aplicados, pagos mixtos y conciliación de ventas con pagos.'} }}</p>@endif
        <p class="report-context"><span>{{ $filters['from'] }} al {{ $filters['until'] }}</span><span>{{ $data->timezone }}</span><span>Generado {{ $presentation::value($data->generatedAt,'datetime',$data->timezone) }}</span></p>
    </div>
    <div class="report-export-block">
        @can('reports.export')
            <div class="report-export-actions" aria-label="Exportaciones del conjunto filtrado">
                @foreach(['pdf'=>'Exportar PDF','xlsx'=>'Exportar Excel'] as $format=>$label)
                    <form method="post" action="{{ route('reports.export',['report'=>$data->report,'format'=>$format]) }}">
                        @csrf
                        @foreach($filters as $key=>$value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endforeach
                        <button type="submit" class="report-action ui-button ui-button--secondary" @disabled($data->total>($format==='pdf'?300:1000)) aria-describedby="report-export-limits"><x-ui.icon name="receipt" />{{ $label }}</button>
                    </form>
                @endforeach
            </div>
        @endcan
        <p id="report-export-limits" class="report-help">Conjunto completo · PDF hasta 300 filas · Excel hasta 1,000.<br>Cada generación autorizada queda registrada.</p>
    </div>
</header>
