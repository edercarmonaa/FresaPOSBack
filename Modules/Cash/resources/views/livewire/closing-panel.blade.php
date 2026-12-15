<section class="cash-closing ui-cash-closing-component">
    @if($errors->any() && !($formOpen && $receipt === []))<div role="alert" class="ui-cash-error"><strong>No se completó la operación.</strong><ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul></div>@endif
    @if($pending)
        <div class="ui-cash-warning ui-cash-recovery" role="status">
            <p>El cierre sigue en proceso. Consulta el estado; no prepares otra clave.</p>
            @if($key !== '')<x-ui.button variant="secondary" wire:click="queryClosing" wire:loading.attr="disabled">Consultar estado del cierre</x-ui.button>@endif
        </div>
    @endif
    <section class="ui-cash-panel ui-cash-count-panel" data-cash-tab-panel="closing" aria-labelledby="cash-closing-title">
        <header><h2 id="cash-closing-title" class="ui-section-title">Arqueo y cierre</h2><p class="ui-cash-help">Cuenta el efectivo físico antes de confirmar. El resultado se mostrará cuando la sesión quede cerrada.</p></header>
    <div class="ui-admin-actions">
        @if($canClose)<button type="button" wire:click="beginClosing" data-cash-count-open aria-haspopup="dialog" wire:loading.attr="disabled" @disabled($pending) class="ui-button ui-button--primary">Iniciar arqueo ciego</button>@endif
        @if($key !== '' && !$pending)<button type="button" wire:click="queryClosing" wire:loading.attr="disabled" class="ui-button ui-button--secondary">Consultar estado del cierre</button>@endif
        <span wire:loading role="status" class="p-3">Procesando; conserva esta intención…</span>
        <span wire:offline role="alert" class="ui-cash-offline">Sin conexión. Conserva el conteo y consulta el estado antes de reintentar.</span>
    </div>
    @if($pendingTotal > 0)
        <div role="alert" class="ui-cash-warning"><strong>Cierre bloqueado: {{ \Modules\Core\Contracts\IntegerDisplay::format($pendingTotal) }} ventas pendientes.</strong><p>Resuelve las ventas abiertas, pausadas o en corrección mediante las operaciones autorizadas del POS. No se cancelan ni trasladan automáticamente.</p><ul class="mt-3">@foreach($pendingSales as $sale)<li class="ui-cash-reference"><a href="{{ route('sales.pos',['sale'=>$sale['id']]) }}">{{ $sale['id'] }}</a> · {{ $sale['type'] }} · {{ ['open'=>'Abierta','paused'=>'Pausada','correcting'=>'En corrección'][$sale['status']] ?? $sale['status'] }}@if($sale['table_id']) · Mesa {{ $sale['table_id'] }}@endif</li>@endforeach</ul>@if($pendingTotal > count($pendingSales))<p>Se muestran las primeras 25; el POS permite consultar las demás.</p>@endif<a href="{{ route('sales.pos') }}" class="mt-3 underline">Regresar al POS</a></div>
    @endif
    </section>
    <section class="ui-cash-panel ui-cash-history" data-cash-tab-panel="history">
        <header><h2 class="ui-section-title">Historial de cierres</h2><p class="ui-cash-help">Consulta sesiones anteriores y abre su resumen financiero.</p></header>
        <form wire:submit="filterHistory" class="ui-cash-filter-grid">
            <div><label for="closing-date">Fecha de cierre UTC</label><input id="closing-date" type="date" wire:model="date"></div>
            <div><label for="closing-user">Usuario de cierre</label><select id="closing-user" wire:model="closedBy"><option value="">Todos los usuarios</option>@foreach(($filterOptions['users'] ?? []) as $user)<option value="{{ $user['id'] }}">{{ $user['name'] }}</option>@endforeach</select></div>
            <div><label for="closing-register">Caja</label><select id="closing-register" wire:model="registerId"><option value="">Todas las cajas</option>@foreach(($filterOptions['registers'] ?? []) as $register)<option value="{{ $register['id'] }}">{{ $register['name'] }}</option>@endforeach</select></div>
            <div><label for="closing-state">Estado</label><select id="closing-state" wire:model="historyStatus"><option value="closed">Cerradas</option><option value="open">Abiertas (sin cierre histórico)</option></select></div>
            <button type="submit" wire:loading.attr="disabled" class="ui-button ui-button--secondary">Filtrar historial</button>
            <button type="button" wire:click="clearFilters" wire:loading.attr="disabled" class="ui-button ui-button--secondary">Limpiar filtros</button>
        </form>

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
        <div class="ui-cash-history-footer">
            <p>{{ \Modules\Core\Contracts\IntegerDisplay::format($history['total']) }} cierres · Página {{ \Modules\Core\Contracts\IntegerDisplay::format($history['page']) }}</p>
        <nav aria-label="Páginas de cierres" class="ui-admin-actions"><button type="button" wire:click="changePage({{ max(1,$page-1) }})" @disabled($page<=1) wire:loading.attr="disabled" class="ui-button ui-button--secondary">Anterior</button><button type="button" wire:click="changePage({{ $page+1 }})" @disabled($page*10 >= $history['total']) wire:loading.attr="disabled" class="ui-button ui-button--secondary">Siguiente</button></nav>
        </div>
    </section>
    @if($formOpen && $receipt === [])
        <dialog class="ui-cash-movement-dialog ui-cash-count-dialog" data-cash-count-dialog wire:ignore.self aria-labelledby="cash-count-dialog-title">
            <header class="ui-cash-operational-dialog-heading"><h2 id="cash-count-dialog-title" class="ui-section-title">Arqueo ciego</h2></header>
            <form wire:submit="confirmClosing" aria-describedby="blind-count-help">
                <div class="ui-cash-dialog-fields">
                    <p id="blind-count-help" class="ui-cash-warning">Introduce únicamente lo contado. Al confirmar se guardarán el arqueo y el cierre definitivo. La sesión no podrá reabrirse.</p>
                    <p class="ui-cash-reference">Sesión: {{ $cashSessionId }}</p>
                    @if($errors->any())<div role="alert" class="ui-cash-error" data-cash-count-errors id="cash-count-errors"><strong>No se completó la operación.</strong><ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul></div>@endif
                    <div class="ui-field">
                        <label for="closing-counted">Efectivo contado</label>
                        <input id="closing-counted" wire:model="countedCash" type="text" inputmode="decimal" pattern="[0-9]{1,15}(\.[0-9]{1,2})?" maxlength="18" autocomplete="off" required
                            aria-describedby="closing-precision{{ $errors->hasAny(['countedCash', 'counted_cash']) ? ' cash-count-errors' : '' }}"
                            aria-invalid="{{ $errors->hasAny(['countedCash', 'counted_cash']) ? 'true' : 'false' }}">
                        <p id="closing-precision" class="ui-cash-help">Puede ser cero. Usa punto y hasta dos decimales.</p>
                    </div>
                    <div class="ui-field">
                        <label for="closing-observation">Observación del conteo (obligatoria)</label>
                        <textarea id="closing-observation" wire:model="observation" maxlength="200" rows="3" required
                            aria-invalid="{{ $errors->has('observation') ? 'true' : 'false' }}" @if($errors->has('observation')) aria-describedby="cash-count-errors" @endif></textarea>
                    </div>
                    @if($key !== '' && ($pending || ($submitted ?? false)))
                        <x-ui.button variant="secondary" wire:click="queryClosing" wire:loading.attr="disabled">Consultar estado del cierre</x-ui.button>
                    @endif
                </div>
                <div class="ui-cash-dialog-actions">
                    <button type="submit" wire:loading.attr="disabled" @disabled($pending) class="ui-button ui-button--danger">Confirmar arqueo y cerrar caja</button>
                    <button type="button" wire:click="cancelClosing" wire:loading.attr="disabled" class="ui-button ui-button--secondary" data-cash-count-cancel>Cancelar</button>
                </div>
            </form>
        </dialog>
    @endif
    @if($receipt !== [])
        @include('cash::partials.closing-receipt')
    @endif
</section>
