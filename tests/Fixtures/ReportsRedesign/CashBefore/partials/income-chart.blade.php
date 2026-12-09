<section class="ui-report-card report-income-card" aria-labelledby="chart-title" data-report-income>
    <div class="report-section-heading"><div><h2 id="chart-title">Ingreso confirmado por día comercial</h2><p class="report-help">Días con ventas registradas · {{ $data->timezone }}</p></div><x-ui.icon name="chart" /></div>
    @if($data->series)
        @php($max=$presentation::maximum($data->series,'income'))
        <div class="report-chart {{ count($data->series)<=14 ? 'report-chart--columns' : 'report-chart--rows' }}" role="region" aria-label="Ingreso confirmado por día comercial; fechas e importes" tabindex="0">
        @foreach($data->series as $day)
            @if(count($data->series)<=14)
                <div class="report-chart-column">
                    <strong>${{ \Modules\Core\Contracts\DecimalDisplay::format($day['income'], true) }}</strong>
                    <svg aria-hidden="true" viewBox="0 0 1 {{ $max }}" preserveAspectRatio="none"><title>{{ substr($day['business_date'],0,10) }}: ${{ \Modules\Core\Contracts\DecimalDisplay::format($day['income'], true) }}</title><rect width="1" height="{{ $day['income'] }}" transform="translate(0,{{ $max }}) scale(1,-1)" fill="currentColor" /></svg>
                    <span>{{ substr($day['business_date'],0,10) }}</span>
                </div>
            @else
                <div class="report-chart-row"><span>{{ substr($day['business_date'],0,10) }}</span><svg aria-hidden="true" viewBox="0 0 {{ $max }} 1" preserveAspectRatio="none"><title>{{ substr($day['business_date'],0,10) }}: ${{ \Modules\Core\Contracts\DecimalDisplay::format($day['income'], true) }}</title><rect width="{{ $day['income'] }}" height="1" fill="currentColor" /></svg><strong>${{ \Modules\Core\Contracts\DecimalDisplay::format($day['income'], true) }}</strong></div>
            @endif
        @endforeach
        </div>
        <p class="report-help report-chart-note">{{ count($data->series)<=14 ? 'Eje horizontal: día comercial · Eje vertical: ingreso confirmado en moneda.' : 'Cada fila identifica un día comercial; la longitud representa su ingreso confirmado en moneda.' }} Se muestran todos los días recibidos, incluidos los de ingreso cero; no se completan días sin registros. Valores disponibles también en la tabla de resultados.</p>
    @else
        <div class="report-empty"><x-ui.icon name="chart" /><p>No hay días con ventas registradas para este rango.</p><span>Sin registros no equivale a un ingreso de cero.</span></div>
    @endif
</section>
