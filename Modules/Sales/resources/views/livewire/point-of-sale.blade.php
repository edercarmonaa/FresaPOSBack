<section class="pos ui-pos-module" @pos-cart-cleared.window="ticket = false" x-data="{ ticket: false, overlay: false, mobile: innerWidth < 1024 }" @resize.window="mobile = innerWidth < 1024" @pos-dialog-state="overlay = $event.detail.open" @keydown.escape.window="if (!overlay) ticket = false" @pos-error.window="if (ticket && mobile) $nextTick(() => $refs.ticketPanel.scrollTop = 0)" @pos-cart-reveal="if (mobile) { ticket = true; $nextTick(() => $refs.panelHeading?.focus()) }" aria-labelledby="pos-title">
    @php
        $checkoutId = $saleId ?? $paidId;
        $showCheckout = $checkoutId && in_array('sales.close', $actor->permissions, true) && in_array('cash.view', $actor->permissions, true) && \Illuminate\Support\Facades\Schema::hasTable('sales_daily_sequences');
        $showOperations = $saleId && \Illuminate\Support\Facades\Schema::hasTable('sales_operation_reasons') && (in_array('sales.cancel', $actor->permissions, true) || in_array('sales.special.authorize', $actor->permissions, true));
        $showDiscounts = $saleId && \Illuminate\Support\Facades\Schema::hasColumn('sales_sales', 'discount_type') && array_diff(['sales.discounts.apply', 'sales.special.authorize', 'sales.open.update'], $actor->permissions) === [];
        $showCorrections = $paidId && \Illuminate\Support\Facades\Schema::hasTable('sales_corrections');
        $showReceipt = $paidId && in_array('tickets.view', $actor->permissions, true);
    @endphp
    @include('sales::partials.styles')
    <header class="pos-heading pos-operating-bar">
        <div class="pos-operating-identity">
            <nav class="pos-tabs pos-sections" aria-label="Secciones del punto de venta">
                <h1 id="pos-title" class="pos-section-title">Tu espacio de venta</h1>
                <button type="button" wire:click="showManagement(false)" aria-pressed="{{ !$managing ? 'true' : 'false' }}" wire:loading.attr="disabled">TPV</button>
                <button type="button" wire:click="showManagement(true)" aria-pressed="{{ $managing ? 'true' : 'false' }}" wire:loading.attr="disabled">Gestionar ventas</button>
            </nav>
            <x-ui.badge :tone="$cash ? 'success' : 'neutral'">{{ $cash ? 'Sesión de caja activa' : 'Sin caja activa' }}</x-ui.badge>
            @if($cashSessionId)<details class="pos-register-reference"><summary>Referencia de caja</summary><span class="pos-id">{{ $cashSessionId }}</span></details>@endif
        </div>
        <div class="pos-employee"><div><span class="pos-muted">Empleado activo</span><strong>{{ $actor->name }}</strong></div><a href="{{ route('auth.account') }}">Cambiar empleado</a></div>
    </header>
    @if($intentPending)
        <div class="pos-notice" role="status"><strong>Operación en proceso.</strong><p>Conservamos la misma intención. Consulta su estado antes de preparar otra.</p><button type="button" wire:click="resolveIntent" wire:loading.attr="disabled">Consultar intención pendiente</button></div>
    @elseif(!$cash)
        <div class="pos-notice" role="status"><strong>No hay sesión de caja abierta válida para esta operación.</strong><p>No hay ventas abiertas disponibles para esta sesión. Puedes consultar productos y mesas.</p>@can('cash.view')<a href="{{ route('cash.desk') }}">Consultar caja</a>@endcan</div>
    @elseif(!$critical)
        <div class="pos-notice" role="status"><strong>Apertura y agregado temporalmente no disponibles.</strong><p>Estas operaciones requieren la integración de idempotencia durable.</p></div>
    @endif
    <div class="pos-feedback" aria-live="polite" aria-atomic="true">
        @include('sales::partials.pos-network')
        @if($stale)<p class="pos-notice" role="status">Esta venta cambió desde tu última consulta. Usa «Actualizar vista» antes de editar. Tus notas pendientes se conservan.</p>@endif
        @if($status !== '')<p class="pos-success" role="status">{{ $status }}</p>@endif
        @if($errors->any())<div class="pos-error" role="alert"><strong>No se completó la operación.</strong><ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul><p>Tus notas pendientes se conservan. Actualiza la venta antes de reintentar.</p></div>@endif
        <p wire:loading.delay role="status" class="pos-muted">Actualizando… Espera un momento.</p>
    </div>

    @if($paidId)
        <div class="pos-row pos-paid" wire:key="paid-{{ $paidId }}">
            <strong role="status">Venta cobrada · Folio {{ $paidNumber }}</strong>
            @if($showReceipt)<x-ui.button variant="secondary" data-ui-dialog-open="pos-receipt-dialog" aria-haspopup="dialog">Ver ticket</x-ui.button>@endif
            @if(!$saleId && $showCheckout)<x-ui.button variant="secondary" data-ui-dialog-open="pos-checkout-dialog" aria-haspopup="dialog">Consultar cobro</x-ui.button>@endif
            @if($showCorrections)<x-ui.button variant="secondary" data-ui-dialog-open="pos-corrections-dialog" aria-haspopup="dialog">Correcciones</x-ui.button>@endif
        </div>
    @endif
    @if($managing)
        @include('sales::partials.session-sales')
    @else
    <div class="pos-sale-toolbar"><div class="pos-tabs" aria-label="Tipo de venta"><button type="button" wire:click="selectMode('counter')" aria-pressed="{{ $mode === 'counter' ? 'true' : 'false' }}" wire:loading.attr="disabled">Mostrador</button><button type="button" wire:click="selectMode('table')" aria-pressed="{{ $mode === 'table' ? 'true' : 'false' }}" wire:loading.attr="disabled">Mesas</button></div><button type="button" wire:click="refreshSale" wire:loading.attr="disabled">Actualizar vista</button>@if($mode === 'table')<x-ui.button variant="secondary" data-ui-dialog-open="pos-sales-dialog" aria-haspopup="dialog">Ver mesas</x-ui.button>@endif@if($mode === 'counter')<button type="button" class="pos-primary" wire:click="startSale" @disabled(!$critical || !in_array('sales.create', $actor->permissions, true) || $saleId !== null) wire:loading.attr="disabled" aria-describedby="pos-opening-help">Iniciar venta</button>@endif</div>
    <div class="pos-workspace">
        <div class="pos-main">
            <section class="pos-card" aria-labelledby="pos-catalog-title">
                <div class="pos-row"><h2 id="pos-catalog-title">Catálogo de productos</h2><span class="pos-muted">{{ \Modules\Core\Contracts\IntegerDisplay::format($products?->total ?? 0) }} disponibles</span></div>
                <label for="pos-search" class="pos-label pos-spaced">Buscar producto</label><div class="pos-search"><input id="pos-search" type="search" aria-keyshortcuts="Alt+B" wire:model.live.debounce.350ms="search" maxlength="100" placeholder="Nombre del producto…" aria-describedby="pos-search-help"><button type="button" wire:click="clearSearch" wire:loading.attr="disabled">Limpiar</button></div><p id="pos-search-help" class="pos-muted pos-small">Busca por nombre; no necesitas escribir acentos ni mayúsculas. <span class="pos-search-shortcut">Atajo <kbd>Alt+B</kbd></span></p>
                <div class="pos-categories" aria-label="Filtrar por categoría"><button type="button" wire:click="selectCategory" aria-pressed="{{ $categoryFilter === '' ? 'true' : 'false' }}">Todas</button>@foreach($categories?->items ?? [] as $category)<button type="button" wire:key="category-{{ $category->id }}" wire:click="selectCategory('{{ $category->id }}')" aria-pressed="{{ $categoryFilter === $category->id ? 'true' : 'false' }}">{{ $category->name }}</button>@endforeach</div>
                @if($categoryFilter !== '')<p class="pos-muted">Categoría seleccionada: <strong>{{ $categoryName }}</strong></p>@endif
                @if($categories && $categories->total === 0)<p class="pos-muted">No hay categorías disponibles.</p>@endif
                @if($categories) @include('sales::partials.pagination', ['total'=>$categories->total, 'size'=>10, 'page'=>$categoryPage, 'target'=>'categoryPage', 'label'=>'categorías']) @endif
                <div class="pos-products">
                    @forelse($products?->items ?? [] as $product)
                        <article class="pos-product" wire:key="product-{{ $product->id }}">
                            @if(isset($images[$product->id]))<img src="{{ $images[$product->id] }}" alt="{{ $product->name }}" loading="lazy" width="240" height="160">@else<div class="pos-product-placeholder" role="img" aria-label="{{ $product->name }} · sin imagen"><x-ui.icon name="package" /></div>@endif
                            <div class="pos-product-body"><h3>{{ $product->name }}</h3><strong class="pos-money">${{ \Modules\Core\Contracts\DecimalDisplay::format($product->price, true) }}</strong><button type="button" wire:click="chooseProduct('{{ $product->id }}')" data-pos-editor-request="product-{{ $product->id }}" @disabled(!$critical || !$editable) wire:loading.attr="disabled" aria-label="Seleccionar {{ $product->name }}" aria-describedby="pos-product-help">Seleccionar</button></div>
                        </article>
                    @empty<p class="pos-empty">No hay productos disponibles con estos filtros. Prueba otra búsqueda o limpia los filtros.</p>@endforelse
                </div>
                <p id="pos-product-help" class="pos-muted pos-small pos-spaced">{{ !$cash ? 'Agregar productos requiere una venta abierta y una caja real.' : (!$critical ? 'Agregar productos requiere idempotencia durable.' : 'Selecciona una venta abierta con permiso de edición para agregar productos.') }}</p>
                @if($products) @include('sales::partials.pagination', ['total'=>$products->total, 'size'=>10, 'page'=>$productPage, 'target'=>'productPage', 'label'=>'productos']) @endif
            </section>
        </div>
        <aside id="pos-cart-panel" class="pos-ticket pos-card" x-ref="ticketPanel" :class="{ 'pos-ticket-open': ticket }" x-trap.inert.noscroll="ticket && mobile && !overlay" :role="mobile ? 'dialog' : 'complementary'" :aria-modal="ticket && mobile ? 'true' : null" aria-labelledby="pos-sale-title" @keydown.escape="if (!overlay) ticket = false">
            <div class="pos-row pos-cart-heading"><div><p class="pos-eyebrow">Venta actual</p><h2 id="pos-sale-title" tabindex="-1" x-ref="panelHeading">{{ $saleId ? ($currentSale['type'] === 'table' ? 'Venta de mesa' : 'Mostrador') : 'Todo listo para empezar' }}</h2></div><button type="button" class="pos-mobile-only" @click="ticket = false; $refs.ticketButton.focus()">Cerrar panel</button></div>
            @include('sales::partials.pos-network')
            @if($errors->any())<div class="pos-error pos-spaced" role="alert"><strong>Revisa la operación</strong><ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul><p>Tus notas pendientes se conservan.</p></div>@endif
            @if($saleId)
                <p class="pos-id pos-sale-reference" data-pos-active-sale="{{ $saleId }}">{{ $saleId }}</p><div class="pos-row"><span class="pos-badge">{{ ['open'=>'Abierta','paused'=>'Pausada','closed'=>'Cerrada','cancelled'=>'Cancelada','reopened'=>'Reabierta'][$currentSale['state']] }}</span><button type="button" wire:click="clearSale" wire:loading.attr="disabled">Cambiar venta</button></div>
                @if($currentSale['table_id'])<p class="pos-id">Mesa: {{ $currentSale['table_name'] }}</p>@endif
                <p class="pos-muted pos-small">Empleado activo: {{ $actor->name }}</p>
                <div class="pos-lines" tabindex="0" role="region" aria-label="Productos de la venta">
                    @forelse($currentSale['items'] as $item)
                        <article class="pos-line" wire:key="item-{{ $item['id'] }}"><div class="pos-row"><strong>{{ $item['name'] }}</strong><strong class="pos-money">${{ \Modules\Core\Contracts\DecimalDisplay::format($item['line_total'], true) }}</strong></div><p class="pos-muted pos-small">{{ \Modules\Core\Contracts\IntegerDisplay::format($item['quantity']) }} × ${{ \Modules\Core\Contracts\DecimalDisplay::format($item['unit_price'], true) }} · Precio aplicado</p>@if($item['note'])<p class="pos-line-note">{{ $item['note'] }}</p>@endif
                        @if($item['removed_at'])<span class="pos-muted">Línea retirada · Conservada en historial</span>@else<div class="pos-quantity-controls"><button type="button" wire:click="adjustQuantity('{{ $item['id'] }}', -1)" @disabled(!$editable) wire:loading.attr="disabled" aria-label="Disminuir cantidad de {{ $item['name'] }}">−</button><span>{{ \Modules\Core\Contracts\IntegerDisplay::format($item['quantity']) }}</span><button type="button" wire:click="adjustQuantity('{{ $item['id'] }}', 1)" @disabled(!$editable) wire:loading.attr="disabled" aria-label="Aumentar cantidad de {{ $item['name'] }}">+</button><button type="button" wire:click="editItem('{{ $item['id'] }}')" data-pos-editor-request="item-{{ $item['id'] }}" @disabled(!$editable) wire:loading.attr="disabled">Cantidad / nota</button></div>@endif</article>
                    @empty<p class="pos-empty">Esta venta aún no tiene productos.</p>@endforelse
                </div>
                <footer class="pos-cart-footer"><dl class="pos-totals"><div><dt>Subtotal</dt><dd>${{ \Modules\Core\Contracts\DecimalDisplay::format($currentSale['subtotal'], true) }}</dd></div><div><dt>Descuento registrado</dt><dd>${{ \Modules\Core\Contracts\DecimalDisplay::format($currentSale['discount'], true) }}</dd></div><div class="pos-total"><dt>Total</dt><dd>${{ \Modules\Core\Contracts\DecimalDisplay::format($currentSale['total'], true) }}</dd></div></dl>
                @if(isset($currentSale['discount_authorization']))<p class="pos-muted pos-small">Descuento {{ $currentSale['discount_authorization']['type']==='percent' ? 'porcentual' : 'fijo' }}: {{ \Modules\Core\Contracts\DecimalDisplay::format($currentSale['discount_authorization']['value'], true) }}{{ $currentSale['discount_authorization']['type']==='percent' ? ' %' : '' }} · Autorizado {{ $currentSale['discount_authorization']['authorized_at'] }} UTC</p>@endif

                <div class="pos-cart-actions">@if($showCheckout)<x-ui.button variant="primary" data-ui-dialog-open="pos-checkout-dialog" :data-pos-cash-start="$currentSale['state'] === 'open' ? 'true' : null" aria-haspopup="dialog">{{ $currentSale['state'] === 'open' ? 'Cobrar' : 'Consultar cobro' }}</x-ui.button>@endif
@if($showOperations)<x-ui.button variant="secondary" data-ui-dialog-open="pos-operations-dialog" aria-haspopup="dialog">Retiro o cancelación</x-ui.button>@endif
@if($showDiscounts)<x-ui.button variant="secondary" data-ui-dialog-open="pos-discounts-dialog" aria-haspopup="dialog">Descuento</x-ui.button>@endif
<x-ui.button variant="secondary" data-ui-dialog-open="pos-note-dialog" aria-haspopup="dialog">Nota general</x-ui.button></div>
                @if($currentSale['type'] === 'counter')<div class="pos-row pos-spaced"><button type="button" wire:click="pauseSale" @disabled(!$editable) wire:loading.attr="disabled">Pausar venta</button><button type="button" wire:click="resumeSale" @disabled(!$cash || $currentSale['state'] !== 'paused' || !in_array('sales.open.update', $actor->permissions, true)) wire:loading.attr="disabled">Recuperar venta</button></div>@endif

                        <div class="pos-future pos-spaced"><p class="pos-muted pos-small">Retirar o cancelar requiere motivos autorizados. Las devoluciones permanecen bloqueadas.</p></div>
                </footer>
            @else
                <div class="pos-ticket-empty"><span aria-hidden="true">＋</span><h3>Selecciona una venta</h3><p>Consulta una venta de mostrador o elige una mesa ocupada. Aquí verás sus productos e importes.</p></div>
            @endif
        </aside>
    </div>
    @include('sales::partials.pos-dialogs')
    @endif
    <div class="ui-pos-financial">
@if($showCheckout)<x-ui.dialog id="pos-checkout-dialog" title="Cobro de venta" class="pos-dialog pos-dialog--wide" wire:ignore.self>
    @include('sales::partials.pos-network')
    <livewire:sales.checkout :sale-id="$checkoutId" :key="'checkout-'.$checkoutId" />
</x-ui.dialog>@endif
@if($showOperations)<x-ui.dialog id="pos-operations-dialog" title="Motivos autorizados" class="pos-dialog pos-dialog--wide" wire:ignore.self>
    @include('sales::partials.pos-network')
    <livewire:sales.operations :sale-id="$saleId" :key="'operations-'.$saleId" />
</x-ui.dialog>@endif
@if($showDiscounts)<x-ui.dialog id="pos-discounts-dialog" title="Descuento autorizado" class="pos-dialog pos-dialog--wide" wire:ignore.self>
    @include('sales::partials.pos-network')
    <livewire:sales.discounts :sale-id="$saleId" :key="'discounts-'.$saleId" />
</x-ui.dialog>@endif
@if($showCorrections)<x-ui.dialog id="pos-corrections-dialog" title="Corrección de venta pagada" class="pos-dialog pos-dialog--wide" wire:ignore.self>
    @include('sales::partials.pos-network')
    <livewire:sales.corrections :sale-id="$paidId" :key="'corrections-'.$paidId" />
</x-ui.dialog>@endif
    </div>
    @if($showReceipt)
        <x-ui.dialog id="pos-receipt-dialog" title="Ticket de 80 mm" class="pos-dialog pos-dialog--wide" wire:ignore.self>
            <div wire:ignore wire:key="pos-receipt-preview-{{ $paidId }}">
                <iframe class="pos-receipt-frame" data-pos-receipt-frame="{{ route('tickets.preview', ['id'=>$paidId]) }}" title="Vista previa del ticket" referrerpolicy="no-referrer"></iframe>
            </div>
            <x-slot:footer>
                <a href="{{ route('tickets.preview', ['id'=>$paidId]) }}" class="ui-button ui-button--secondary pos-ticket-link">Ver ticket / preparar impresión en página completa</a>
            </x-slot:footer>
        </x-ui.dialog>
    @endif
    @unless($managing)
    <button type="button" class="pos-mobile-ticket" x-ref="ticketButton" @click="ticket = true; $nextTick(() => setTimeout(() => $refs.panelHeading?.focus(), 30))" :aria-expanded="ticket" aria-controls="pos-cart-panel">Ver venta actual <strong>${{ \Modules\Core\Contracts\DecimalDisplay::format($saleId ? $currentSale['total'] : '0.0000', true) }}</strong></button>
    @endunless
    <div class="pos-connection" wire:offline role="alert">Sin conexión. Conserva tus notas y actualiza la venta al recuperar la conexión. Si la sesión expiró, <a href="{{ route('login') }}">inicia sesión de nuevo</a>.</div>
</section>
@script
<script>
    const root = $wire.$el;
    const notify = (message, login = false) => {
        if (!root.isConnected) return;
        root.querySelectorAll('[data-pos-network]').forEach(banner => {
            banner.querySelector('[data-pos-network-message]').textContent = message;
            banner.querySelector('[data-pos-network-login]').hidden = !login;
            banner.hidden = false;
            if (banner.getBoundingClientRect().width > 0) banner.scrollIntoView({block: 'nearest'});
        });
    };
    if (window.posStopIntercept) window.posStopIntercept();
    window.posStopIntercept = Livewire.interceptRequest(({request, onError, onFailure}) => {
        if (!root.isConnected) return;
        request.options.headers['Accept'] = 'application/json';
        onError(({response, preventDefault}) => {
            preventDefault();
            notify([401, 419].includes(response.status)
                ? 'La sesión expiró o cambió. Vuelve a iniciar sesión antes de continuar; tus notas siguen en pantalla.'
                : response.status === 403
                    ? 'El empleado activo o sus permisos cambiaron. Vuelve a abrir Punto de venta con tu acceso actual.'
                    : 'No se confirmó la operación. Conserva tus notas y consulta el estado de la operación antes de reintentar.', [401, 419].includes(response.status));
        });
        onFailure(() => notify('Sin conexión. Al recuperar la conexión, consulta el estado de la operación antes de reintentar.'));
    });
</script>
@endscript
