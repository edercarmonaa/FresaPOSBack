<section class="ui-report-card report-commercial-visual" data-commercial-visual aria-labelledby="commercial-visual-title">
    <div class="report-section-heading"><div><h2 id="commercial-visual-title">Productos de esta página</h2><p class="report-help">Cantidad vendida · Página {{ $data->page }}, en el orden consultado. No es un ranking global.</p></div><x-ui.icon name="package" /></div>
    @if(!$data->items)
        <p class="report-help">Sin productos para representar. No se genera una gráfica sin registros.</p>
    @else
        @php($visualMax=$presentation::maximum($data->items,'quantity'))
        <div class="report-commercial-bars" role="region" tabindex="0" aria-label="Cantidades de productos de la página actual">
        @foreach($data->items as $visualItem)
            <div class="report-commercial-bar-row">
                <div class="report-commercial-bar-label"><strong>{{ $visualItem['product_name'] }}</strong><span>{{ $visualItem['category_name']??'—' }}</span></div>
                <div class="report-commercial-bar-values"><strong>{{ \Modules\Core\Contracts\IntegerDisplay::format($visualItem['quantity']) }} unidades</strong><span>{{ $presentation::value($visualItem['amount'],'money',$data->timezone) }} bruto histórico</span></div>
                <svg aria-hidden="true" viewBox="0 0 {{ $visualMax }} 1" preserveAspectRatio="none"><title>{{ $visualItem['product_name'] }}</title><rect width="{{ $visualItem['quantity'] }}" height="1" fill="currentColor" /></svg>
            </div>
        @endforeach
        </div>
    @endif
    <p class="report-help">Bruto histórico antes del descuento de la venta; distinto al ingreso neto, utilidad o cobro.</p>
</section>
