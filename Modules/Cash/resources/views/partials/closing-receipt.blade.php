@php($outcome = ['balanced'=>['Caja cuadrada','success'],'shortage'=>['Faltante','error'],'surplus'=>['Sobrante','warning']][$receipt['outcome']] ?? ['Resultado no disponible','neutral'])
@php($money = static fn ($field) => isset($receipt[$field]) ? '$ '.\Modules\Core\Contracts\DecimalDisplay::format($receipt[$field], true) : 'No disponible')
<dialog class="ui-cash-summary-dialog" data-cash-summary-dialog wire:ignore.self wire:key="cash-summary-{{ $receipt['id'] }}" aria-labelledby="cash-summary-dialog-title">
    <div class="ui-cash-summary-heading">
        <div>
            <h2 id="cash-summary-dialog-title" class="ui-section-title">Resumen del cierre de caja</h2>
            <p class="ui-cash-help">{{ $receipt['register_name'] }}</p>
        </div>
        <button type="button" class="ui-shell-button" data-cash-summary-close aria-label="Cerrar resumen" title="Cerrar resumen"><x-ui.icon name="close" /></button>
    </div>
    <article data-closing-receipt class="ui-cash-receipt" aria-labelledby="closing-result-title" tabindex="0">
        <div class="ui-cash-card-heading">
            <h3 id="closing-result-title" class="ui-section-title">Caja cerrada</h3>
            <x-ui.badge :tone="$outcome[1]">{{ $outcome[0] }}</x-ui.badge>
        </div>
        <dl class="ui-cash-receipt-kpis">
            @foreach(['expected_cash'=>'Efectivo esperado','counted_cash'=>'Efectivo contado','difference'=>'Diferencia'] as $field=>$label)
                <div @class(['ui-cash-kpi', 'ui-cash-kpi--'.$outcome[1] => $field === 'difference'])>
                    <dt>{{ $label }}</dt><dd>{{ $money($field) }}</dd>
                </div>
            @endforeach
        </dl>
        <div class="ui-cash-receipt-breakdown">
            <section class="ui-cash-receipt-block">
                <h4>Composición del efectivo</h4>
                <dl class="ui-cash-receipt-list">
                    @foreach(['opening_fund'=>'Fondo inicial','confirmed_sales_cash'=>'Efectivo neto de ventas','cash_in'=>'Entradas autorizadas','cash_out'=>'Salidas autorizadas','expected_cash'=>'Efectivo esperado'] as $field=>$label)
                        <div><dt>{{ $label }}</dt><dd>{{ $money($field) }}</dd></div>
                    @endforeach
                </dl>
            </section>
            <section class="ui-cash-receipt-block">
                <h4>Actividad comercial</h4>
                <dl class="ui-cash-receipt-list">
                    <div><dt>Ventas cobradas</dt><dd>{{ \Modules\Core\Contracts\IntegerDisplay::format($receipt['closed_sales']) }}</dd></div>
                    <div><dt>Total vendido</dt><dd>{{ $money('total_sold') }}</dd></div>
                </dl>
                <h4>Pagos confirmados por método</h4>
                <ul class="ui-cash-receipt-payments">
                    @forelse($receipt['payment_methods'] as $method)
                        <li><span>{{ ['cash'=>'Efectivo','card'=>'Tarjeta','transfer'=>'Transferencia','other'=>'Otro'][$method['method_code']] }}</span><strong>$ {{ \Modules\Core\Contracts\DecimalDisplay::format($method['applied_amount'], true) }} · {{ $method['payment_count'] }} pagos</strong></li>
                    @empty<li>Sin pagos de venta en esta sesión.</li>@endforelse
                </ul>
            </section>
        </div>
        <section class="ui-cash-receipt-block">
            <h4>Sesión y auditoría</h4>
            <dl class="ui-cash-receipt-audit">
                <div><dt>Caja</dt><dd>{{ $receipt['register_name'] }}</dd></div>
                <div><dt>Sesión</dt><dd class="ui-cash-reference">{{ $receipt['cash_session_id'] }}</dd></div>
                <div><dt>Arqueo</dt><dd class="ui-cash-reference">{{ $receipt['id'] }}</dd></div>
                <div><dt>Usuario de apertura</dt><dd>{{ $receiptUserNames[$receipt['opened_by']] ?? 'Usuario no disponible' }}</dd></div>
                <div><dt>Apertura</dt><dd><time datetime="{{ $receipt['opened_at'] }}">{{ \Modules\Cash\Http\CashDateTime::format($receipt['opened_at']) }}</time></dd></div>
                <div><dt>Usuario de cierre</dt><dd>{{ $receiptUserNames[$receipt['closed_by']] ?? 'Usuario no disponible' }}</dd></div>
                <div><dt>Cierre</dt><dd><time datetime="{{ $receipt['closed_at'] }}">{{ \Modules\Cash\Http\CashDateTime::format($receipt['closed_at']) }}</time></dd></div>
            </dl>
        </section>
        <section class="ui-cash-receipt-block"><h4>Observación</h4><p>{{ $receipt['observation'] }}</p></section>
        <p class="ui-cash-information">No se generan ajustes para compensar diferencias. Para otro turno, abre expresamente una nueva sesión y registra su fondo inicial.</p>
    </article>
    <div class="ui-cash-summary-footer"><button type="button" class="ui-button ui-button--secondary" data-cash-summary-close>Cerrar</button></div>
</dialog>
