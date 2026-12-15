<section class="reasons-admin ui-reasons-module" aria-labelledby="reasons-title" data-reasons-module>
    <header class="ui-reasons-header">
        <div>
            <p class="ui-reasons-breadcrumb">Administración / Motivos autorizados</p>
            <h1 id="reasons-title" class="ui-heading">Motivos autorizados de ventas</h1>
            <p>Gestiona los motivos disponibles para los empleados autorizados. El código y la operación son permanentes.</p>
        </div>
        <x-ui.button wire:click="create" wire:loading.attr="disabled" data-reasons-open aria-haspopup="dialog"><x-ui.icon name="plus" />Nuevo motivo</x-ui.button>
    </header>

    <aside class="ui-reasons-advisory" aria-label="Restricción operativa">
        <x-ui.icon name="info" />
        <p>Para retirar un producto o cancelar una venta no pagada se requiere un motivo activo compatible. Los cambios solo se aplican a operaciones nuevas.</p>
    </aside>
    @if(!$formOpen && $status)<p role="status" class="ui-reasons-status">{{ $status }}</p>@endif
    @if(!$formOpen && $errors->any())
        <div role="alert" class="ui-reasons-errors"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @if($submitted && !$formOpen)
        <x-ui.button variant="secondary" class="ui-reasons-recover" wire:click="queryOperation" wire:loading.attr="disabled" data-reasons-open>Consultar estado de la operación</x-ui.button>
    @endif

    <div class="ui-reasons-list">
        <div class="ui-reasons-filters" role="group" aria-label="Filtros de motivos">
            <label for="reason-filter-operation">Operación
                <select class="ui-select" id="reason-filter-operation" wire:model.live="filterOperation">
                    <option value="">Todas</option><option value="sale_item_removal">Retiro de producto</option><option value="sale_cancellation">Cancelación</option>
                </select>
            </label>
            <label for="reason-filter-active">Estado
                <select class="ui-select" id="reason-filter-active" wire:model.live="filterActive">
                    <option value="">Todos</option><option value="active">Activo</option><option value="inactive">Inactivo</option>
                </select>
            </label>
        </div>
        @if($reasons['items'] !== [])
            <p class="ui-reasons-table-hint">Desliza la tabla para ver todas las columnas y acciones.</p>
            <x-ui.table caption="Catálogo de motivos autorizados" class="ui-reasons-table">
                <thead><tr>
                    <th scope="col">Código estable</th><th scope="col">Nombre</th><th scope="col">Operación</th>
                    <th scope="col">Descripción</th><th scope="col" class="ui-reasons-order">Orden</th>
                    <th scope="col">Estado</th><th scope="col">Acciones</th>
                </tr></thead>
                <tbody>
                    @foreach($reasons['items'] as $reason)
                        <tr wire:key="reason-{{ $reason['id'] }}">
                            <td><code>{{ $reason['code'] }}</code></td>
                            <th scope="row">{{ $reason['name'] }}</th>
                            <td class="ui-reasons-operation">{{ $reason['operation'] === 'sale_item_removal' ? 'Retiro de producto' : 'Cancelación de venta no pagada' }}</td>
                            <td class="ui-reasons-description">{{ ($reason['description'] ?? '') !== '' ? $reason['description'] : '—' }}</td>
                            <td class="ui-reasons-order">{{ \Modules\Core\Contracts\IntegerDisplay::format($reason['display_order']) }}</td>
                            <td><x-ui.badge :tone="$reason['is_active'] ? 'success' : 'neutral'">{{ $reason['is_active'] ? 'Activo' : 'Inactivo' }}</x-ui.badge></td>
                            <td>
                                <div class="ui-reasons-row-actions">
                                    <x-ui.button variant="secondary" wire:click="edit('{{ $reason['id'] }}')" wire:loading.attr="disabled"
                                        data-reasons-open aria-haspopup="dialog" aria-label="Editar {{ $reason['code'] }}">Editar</x-ui.button>
                                    <x-ui.button variant="secondary" wire:click="changeStatus('{{ $reason['id'] }}')" wire:loading.attr="disabled"
                                        data-reasons-open aria-haspopup="dialog" aria-label="{{ $reason['is_active'] ? 'Desactivar' : 'Activar' }} {{ $reason['code'] }}">
                                        {{ $reason['is_active'] ? 'Desactivar' : 'Activar' }}
                                    </x-ui.button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        @else
            <div class="ui-reasons-empty">
                <x-ui.icon name="clipboard-check" />
                @if($reasons['total'] > 0)
                    <h2>No hay motivos en esta página</h2>
                    <p>Usa la paginación para volver a los registros disponibles.</p>
                @elseif($filterOperation !== '' || $filterActive !== '')
                    <h2>Sin resultados para estos filtros</h2>
                    <p>Cambia la operación o el estado para ampliar la búsqueda.</p>
                @else
                    <h2>No hay motivos configurados</h2>
                    <p>Agrega un motivo para una de las operaciones disponibles.</p>
                    <x-ui.button variant="secondary" wire:click="create" wire:loading.attr="disabled" data-reasons-open aria-haspopup="dialog">Nuevo motivo</x-ui.button>
                @endif
            </div>
        @endif
        <nav aria-label="Paginación de motivos" class="ui-reasons-pagination">
            <span>Página {{ \Modules\Core\Contracts\IntegerDisplay::format($page) }} · {{ \Modules\Core\Contracts\IntegerDisplay::format($reasons['total']) }} {{ $reasons['total'] === 1 ? 'motivo' : 'motivos' }}</span>
            <div class="ui-reasons-page-actions">
                <x-ui.button variant="secondary" wire:click="$set('page', {{ max(1, $page - 1) }})" :disabled="$page <= 1">Anterior</x-ui.button>
                <x-ui.button variant="secondary" wire:click="$set('page', {{ $page + 1 }})" :disabled="$page * 10 >= $reasons['total']">Siguiente</x-ui.button>
            </div>
        </nav>
    </div>

    @if($formOpen)
        @include('sales::partials.reason-dialog')
    @endif
    <p class="ui-reasons-pending" wire:loading role="status">Procesando… Conservamos la intención.</p>
    <p class="ui-reasons-offline" wire:offline role="alert">Sin conexión. Consulta el estado antes de preparar otro cambio.</p>
</section>
