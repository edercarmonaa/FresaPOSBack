<section class="ui-cash-module" aria-labelledby="cash-title" @if($counting) data-cash-blind-ready @endif>
    @php($showOpening = !$session && $canOpen && ($registers[0]->isActive ?? false))
    <header class="ui-cash-header">
        <div>
            <p class="ui-cash-eyebrow">Operación / Caja</p>
            <h1 id="cash-title" class="ui-heading">Centro de operaciones de caja</h1>
            <p class="ui-cash-help">Gestiona la sesión actual, los movimientos de efectivo y los cierres.</p>
        </div>
        <div class="ui-cash-header-actions">
            <x-ui.button variant="secondary" wire:click="refreshState" wire:loading.attr="disabled" data-cash-refresh>Actualizar estado</x-ui.button>
            <span wire:loading.delay wire:target="refreshState" role="status">Consultando caja…</span>
        </div>
    </header>
    <div role="status" aria-live="polite" data-cash-status>@if($status)<p class="ui-cash-status">{{ $status }}</p>@endif</div>
    <div data-cash-network hidden role="alert" class="ui-cash-error">No se pudo actualizar. Conservamos los datos ingresados. Comprueba tu sesión y conexión; consulta el estado de la operación antes de reintentar. <a class="underline" href="{{ route('login') }}">Iniciar sesión</a></div>
    @if(!$showOpening && $errors->any())<div role="alert" class="ui-cash-error"><strong>No se completó la apertura.</strong><ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul></div>@endif
    @if(count($registers) === 0)
        <p class="ui-cash-empty">La caja todavía no ha sido aprovisionada. Contacta al administrador.</p>
    @else
        <article class="ui-cash-card ui-cash-session">
            <div class="ui-cash-card-heading">
                <div>
                    <p class="ui-cash-help">Sesión actual</p>
                    <h2 class="ui-section-title">{{ $registers[0]->name }}</h2>
                </div>
                <div class="ui-cash-session-actions">
                    <x-ui.badge :tone="$counting && $session ? 'warning' : ($session ? 'success' : 'neutral')">
                        {{ $counting && $session ? 'Arqueo en curso' : ($session ? 'Abierta' : 'Sin sesión abierta') }}
                    </x-ui.badge>
                    @if($showOpening)
                        <x-ui.button data-ui-dialog-open="cash-opening-dialog" aria-haspopup="dialog" aria-controls="cash-opening-dialog"><x-ui.icon name="cash-register" />Abrir caja</x-ui.button>
                    @endif
                </div>
            </div>
            @if(!$registers[0]->isActive)<p class="ui-cash-error-text">Caja inactiva. No admite nuevas sesiones.</p>@endif
            @if($session)
                <dl class="ui-cash-details ui-cash-session-details">
                    <div><dt>Responsable de apertura</dt><dd class="font-semibold">{{ $responsible ?? $session['opened_by'] }}</dd></div>
                    @if(!$counting)<div><dt>Fondo inicial</dt><dd class="ui-cash-amount">$ {{ \Modules\Core\Contracts\DecimalDisplay::format($session['opening_fund'], true) }}</dd></div>@endif
                    <div><dt class="ui-muted">Apertura</dt><dd><time datetime="{{ $session['opened_at'] }}">{{ \Modules\Cash\Http\CashDateTime::format($session['opened_at']) }}</time></dd></div>
                    <div><dt>Sesión</dt><dd class="ui-cash-reference">{{ $session['id'] }}</dd></div>
                </dl>
            @elseif($showOpening)
                <p class="ui-cash-help">Registra el fondo inicial para comenzar el turno. Puedes consultar el historial según tus permisos.</p>
            @else
                <p class="ui-cash-help">No tienes permiso para abrir esta caja.</p>
            @endif
        </article>
    @endif
    @if(!$counting)<livewire:cash.movements :key="'cash-movements-'.($session['id'] ?? 'none')" />@endif
    @if($canViewClosings && \Illuminate\Support\Facades\Schema::hasTable('cash_reconciliations'))
        <livewire:cash.closing :key="'cash-closing-'.$actorContext" />
    @endif
    @if($showOpening)
        <x-ui.dialog id="cash-opening-dialog" title="Abrir caja" class="ui-cash-opening-dialog" data-cash-opening-dialog wire:ignore.self>
            <x-slot:close>
                <x-ui.button variant="secondary" data-ui-dialog-close wire:loading.attr="disabled" wire:target="openSession" aria-label="Cerrar apertura"><x-ui.icon name="close" /></x-ui.button>
            </x-slot:close>
            <form wire:submit="openSession" class="cash-form ui-cash-opening-form" aria-describedby="cash-fund-help">
                <div class="ui-cash-dialog-fields">
                    <p class="ui-cash-help">Caja <strong>{{ $registers[0]->name }}</strong></p>
                    @if($errors->any())<div role="alert" class="ui-cash-error" id="cash-opening-errors"><strong>No se completó la apertura.</strong><ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul></div>@endif
                    <label for="cash-fund" class="block font-semibold">Fondo inicial</label>
                    <input id="cash-fund" wire:model="openingFund" type="text" inputmode="decimal" pattern="[0-9]{1,15}(\.[0-9]{1,2})?" maxlength="18" autocomplete="off" autofocus class="ui-input"
                        aria-describedby="cash-fund-help{{ $errors->any() ? ' cash-opening-errors' : '' }}" aria-invalid="{{ $errors->has('opening_fund') ? 'true' : 'false' }}">
                    <p id="cash-fund-help" class="ui-cash-help">Puede ser cero. Usa punto decimal y hasta dos decimales. El fondo se conserva con la sesión.</p>
                </div>
                <div class="ui-cash-dialog-actions">
                    <x-ui.button variant="secondary" data-ui-dialog-close wire:loading.attr="disabled" wire:target="openSession">Cancelar</x-ui.button>
                    <x-ui.button type="submit" wire:loading.attr="disabled">Confirmar apertura de caja</x-ui.button>
                </div>
            </form>
        </x-ui.dialog>
    @endif
    @script
    <script>
        const root = $wire.$el;
        if (window.cashStopIntercept) window.cashStopIntercept();
        window.cashStopIntercept = Livewire.interceptRequest(({ request, onError, onFailure, onSuccess }) => {
            if (!root.isConnected) return;
            request.options.headers.Accept = 'application/json';
            const notice = $wire.$el.querySelector('[data-cash-network]');
            onError(({ preventDefault }) => { preventDefault(); notice.hidden = false; });
            onFailure(() => { notice.hidden = false; });
            onSuccess(() => { notice.hidden = true; });
        });
    </script>
    @endscript
</section>
