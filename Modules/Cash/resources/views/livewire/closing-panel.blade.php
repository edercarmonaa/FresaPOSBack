<section class="cash-closing ui-cash-panel" aria-labelledby="cash-closing-title">
    <header><h2 id="cash-closing-title" class="ui-section-title">Arqueo y cierre de caja</h2><p class="ui-cash-help">Cuenta el efectivo físico antes de confirmar. El resultado se mostrará cuando la sesión quede cerrada.</p></header>
    @if($errors->any())<div role="alert" class="ui-cash-error"><strong>No se completó la operación.</strong><ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul></div>@endif
    <div class="ui-admin-actions">
        @if($canClose)<button type="button" wire:click="beginClosing" data-cash-count-open aria-haspopup="dialog" wire:loading.attr="disabled" @disabled($pending) class="ui-button ui-button--primary">Iniciar arqueo ciego</button>@endif
        @if($key !== '')<button type="button" wire:click="queryClosing" wire:loading.attr="disabled" class="ui-button ui-button--secondary">Consultar estado del cierre</button>@endif
        <span wire:loading role="status" class="p-3">Procesando; conserva esta intención…</span>
        <span wire:offline role="alert" class="ui-cash-offline">Sin conexión. Conserva el conteo y consulta el estado antes de reintentar.</span>
    </div>
    @if($pending)<p role="status" class="ui-cash-warning">El cierre sigue en proceso. Consulta el estado; no prepares otra clave.</p>@endif
    @if($pendingTotal > 0)
        <div role="alert" class="ui-cash-warning"><strong>Cierre bloqueado: {{ \Modules\Core\Contracts\IntegerDisplay::format($pendingTotal) }} ventas pendientes.</strong><p>Resuelve las ventas abiertas, pausadas o en corrección mediante las operaciones autorizadas del POS. No se cancelan ni trasladan automáticamente.</p><ul class="mt-3">@foreach($pendingSales as $sale)<li class="ui-cash-reference"><a href="{{ route('sales.pos',['sale'=>$sale['id']]) }}">{{ $sale['id'] }}</a> · {{ $sale['type'] }} · {{ ['open'=>'Abierta','paused'=>'Pausada','correcting'=>'En corrección'][$sale['status']] ?? $sale['status'] }}@if($sale['table_id']) · Mesa {{ $sale['table_id'] }}@endif</li>@endforeach</ul>@if($pendingTotal > count($pendingSales))<p>Se muestran las primeras 25; el POS permite consultar las demás.</p>@endif<a href="{{ route('sales.pos') }}" class="mt-3 underline">Regresar al POS</a></div>
    @endif
    @if($formOpen && $receipt === [])
        <dialog class="ui-cash-movement-dialog" data-cash-count-dialog wire:ignore.self aria-labelledby="cash-count-dialog-title">
            <h2 id="cash-count-dialog-title" class="ui-section-title">Arqueo ciego</h2>
            @if($errors->any())<div role="alert" class="ui-cash-error" data-cash-count-errors><strong>No se completó la operación.</strong><ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul></div>@endif
        <form wire:submit="confirmClosing" class="space-y-4" aria-describedby="blind-count-help">
            <p id="blind-count-help" class="ui-cash-information">Introduce únicamente lo contado. Al confirmar se guardarán el arqueo y el cierre definitivo. La sesión no podrá reabrirse.</p>
            <p class="ui-cash-reference">Sesión: {{ $cashSessionId }}</p>
            <div><label for="closing-counted" class="block font-semibold">Efectivo contado</label><input id="closing-counted" wire:model="countedCash" type="text" inputmode="decimal" pattern="[0-9]{1,15}(\.[0-9]{1,2})?" maxlength="18" autocomplete="off" required aria-describedby="closing-precision"><p id="closing-precision" class="ui-cash-help">Puede ser cero. Usa punto y hasta dos decimales.</p></div>
            <div><label for="closing-observation" class="block font-semibold">Observación del conteo (obligatoria)</label><textarea id="closing-observation" wire:model="observation" maxlength="200" rows="3" required></textarea></div>
            <button type="submit" wire:loading.attr="disabled" @disabled($pending) class="ui-button ui-button--primary">Confirmar arqueo y cerrar caja</button>
            <button type="button" wire:click="cancelClosing" wire:loading.attr="disabled" class="ui-button ui-button--secondary" data-cash-count-cancel>Cancelar</button>
        </form>
        </dialog>
    @endif
    @if($receipt !== [])
        <dialog class="ui-cash-summary-dialog" data-cash-summary-dialog wire:ignore.self wire:key="cash-summary-{{ $receipt['id'] }}" aria-labelledby="cash-summary-dialog-title">
            <div class="ui-cash-summary-heading"><h2 id="cash-summary-dialog-title" class="ui-section-title">Resumen del cierre de caja</h2><button type="button" class="ui-shell-button" data-cash-summary-close aria-label="Cerrar resumen" title="Cerrar resumen"><x-ui.icon name="close" /></button></div>
        <article data-closing-receipt class="ui-cash-receipt" aria-labelledby="closing-result-title">
            <h3 id="closing-result-title" class="ui-section-title">Caja cerrada · {{ ['balanced'=>'Caja cuadrada','shortage'=>'Faltante','surplus'=>'Sobrante'][$receipt['outcome']] }}</h3>
            <dl class="ui-cash-details">
                @foreach(['register_name'=>'Caja','cash_session_id'=>'Sesión','id'=>'Arqueo','opened_by'=>'Usuario de apertura','opened_at'=>'Apertura','closed_by'=>'Usuario de cierre','closed_at'=>'Cierre','opening_fund'=>'Fondo inicial','closed_sales'=>'Ventas cobradas','total_sold'=>'Total vendido','confirmed_sales_cash'=>'Efectivo neto de ventas','cash_in'=>'Entradas autorizadas','cash_out'=>'Salidas autorizadas','expected_cash'=>'Efectivo esperado','counted_cash'=>'Efectivo contado','difference'=>'Diferencia','observation'=>'Observación'] as $field=>$label)
                    <div><dt class="ui-cash-help">{{ $label }}</dt><dd class="font-semibold">{{ in_array($field, ['opening_fund', 'total_sold', 'confirmed_sales_cash', 'cash_in', 'cash_out', 'expected_cash', 'counted_cash', 'difference'], true) ? \Modules\Core\Contracts\DecimalDisplay::format($receipt[$field], true) : (in_array($field, ['opened_at', 'closed_at'], true) ? \Modules\Cash\Http\CashDateTime::format($receipt[$field]) : (in_array($field, ['opened_by', 'closed_by'], true) ? ($receiptUserNames[$receipt[$field]] ?? 'Usuario no disponible') : ($field === 'closed_sales' ? \Modules\Core\Contracts\IntegerDisplay::format($receipt[$field]) : $receipt[$field]))) }}</dd></div>
                @endforeach
            </dl>
            <h4 class="font-bold">Pagos confirmados por método</h4><ul>@forelse($receipt['payment_methods'] as $method)<li>{{ ['cash'=>'Efectivo','card'=>'Tarjeta','transfer'=>'Transferencia','other'=>'Otro'][$method['method_code']] }}: $ {{ \Modules\Core\Contracts\DecimalDisplay::format($method['applied_amount'], true) }} · {{ \Modules\Core\Contracts\IntegerDisplay::format($method['payment_count']) }} pagos</li>@empty<li>Sin pagos de venta en esta sesión.</li>@endforelse</ul>
            <p>No se generan ajustes para compensar diferencias. Para otro turno, abre expresamente una nueva sesión y registra su fondo inicial.</p>
        </article>
            <div class="ui-cash-summary-footer"><button type="button" class="ui-button ui-button--secondary" data-cash-summary-close>Cerrar</button></div>
        </dialog>
    @endif
    <div class="ui-cash-history">
        <h3 class="ui-section-title">Historial de cierres</h3>
        <form wire:submit="filterHistory" class="ui-cash-filter-grid">
            <div><label for="closing-date">Fecha de cierre UTC</label><input id="closing-date" type="date" wire:model="date"></div>
            <div><label for="closing-user">Usuario de cierre</label><select id="closing-user" wire:model="closedBy"><option value="">Todos los usuarios</option>@foreach(($filterOptions['users'] ?? []) as $user)<option value="{{ $user['id'] }}">{{ $user['name'] }}</option>@endforeach</select></div>
            <div><label for="closing-register">Caja</label><select id="closing-register" wire:model="registerId"><option value="">Todas las cajas</option>@foreach(($filterOptions['registers'] ?? []) as $register)<option value="{{ $register['id'] }}">{{ $register['name'] }}</option>@endforeach</select></div>
            <div><label for="closing-state">Estado</label><select id="closing-state" wire:model="historyStatus"><option value="closed">Cerradas</option><option value="open">Abiertas (sin cierre histórico)</option></select></div>
            <button type="submit" wire:loading.attr="disabled" class="ui-button ui-button--secondary">Filtrar historial</button>
            <button type="button" wire:click="clearFilters" wire:loading.attr="disabled" class="ui-button ui-button--secondary">Limpiar filtros</button>
        </form>
        <p>{{ \Modules\Core\Contracts\IntegerDisplay::format($history['total']) }} cierres · Página {{ \Modules\Core\Contracts\IntegerDisplay::format($history['page']) }}</p>
        <p wire:loading wire:target="showClosing" role="status">Cargando resumen del cierre…</p>
        <div class="ui-cash-history-scroll" role="region" aria-label="Historial de cierres de caja" tabindex="0">
            <table class="ui-cash-history-table">
                <caption class="ui-sr-only">Historial de cierres de caja</caption>
                <thead><tr><th scope="col">Caja</th><th scope="col">Cierre</th><th scope="col">Sesión</th><th scope="col">Esperado</th><th scope="col">Contado</th><th scope="col">Diferencia</th><th scope="col">Resumen</th></tr></thead>
                <tbody>@forelse($history['items'] as $item)
                    <tr wire:key="cash-history-{{ $item['cash_session_id'] }}">
                        <td>{{ $item['register_name'] }}</td><td><time datetime="{{ $item['closed_at'] }}">{{ \Modules\Cash\Http\CashDateTime::format($item['closed_at']) }}</time></td><td class="ui-cash-reference">{{ $item['cash_session_id'] }}</td><td class="ui-cash-history-amount">$ {{ \Modules\Core\Contracts\DecimalDisplay::format($item['expected_cash'], true) }}</td><td class="ui-cash-history-amount">$ {{ \Modules\Core\Contracts\DecimalDisplay::format($item['counted_cash'], true) }}</td><td class="ui-cash-history-amount">$ {{ \Modules\Core\Contracts\DecimalDisplay::format($item['difference'], true) }}</td>
                        <td><button type="button" wire:click="showClosing('{{ $item['cash_session_id'] }}')" wire:loading.attr="disabled" class="ui-shell-button" data-cash-history-summary="{{ $item['cash_session_id'] }}" aria-label="Ver resumen del cierre" title="Ver resumen del cierre" aria-haspopup="dialog"><x-ui.icon name="eye" /></button></td>
                    </tr>
                @empty<tr><td colspan="7">No hay cierres para estos filtros.</td></tr>@endforelse</tbody>
            </table>
        </div>
        <nav aria-label="Páginas de cierres" class="ui-admin-actions"><button type="button" wire:click="changePage({{ max(1,$page-1) }})" @disabled($page<=1) wire:loading.attr="disabled" class="ui-button ui-button--secondary">Anterior</button><button type="button" wire:click="changePage({{ $page+1 }})" @disabled($page*10 >= $history['total']) wire:loading.attr="disabled" class="ui-button ui-button--secondary">Siguiente</button></nav>
    </div>
</section>
