@php
    $states = ['open' => 'Abierta', 'paused' => 'Pausada', 'closed' => 'Pagada', 'cancelled' => 'Cancelada', 'reopened' => 'Reabierta'];
    $columns = ['folio' => 'Folio', 'created_at' => 'Apertura', 'type' => 'Tipo', 'status' => 'Estado', 'closed_at' => 'Cierre', 'total' => 'Total'];
@endphp
<section class="pos-card pos-management" wire:key="session-sales" aria-labelledby="session-sales-title">
    <div class="pos-row">
        <h2 id="session-sales-title">Ventas de la sesión de caja</h2>
        <button type="button" wire:click="$refresh" wire:loading.attr="disabled">Actualizar</button>
    </div>
    @if($cashSessionId)
        <div class="pos-sale-filters">
            <label>Buscar folio
                <input type="search" wire:model.live.debounce.350ms="paidFolio" maxlength="12" inputmode="numeric" placeholder="Folio o parte de él">
            </label>
            <label>Fecha de apertura (UTC)
                <input type="date" wire:model.live="saleDate">
            </label>
            <label>Tipo
                <select wire:model.live="saleType">
                    <option value="">Todos</option>
                    <option value="counter">Mostrador</option>
                    <option value="table">Mesa</option>
                </select>
            </label>
            <label>Estado
                <select wire:change="selectCounterState($event.target.value)">
                    <option value="" @selected($counterState === '')>Todos</option>
                    @foreach($states as $value => $label)
                        <option value="{{ $value }}" @selected($counterState === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button type="button" wire:click="clearSalesFilters" wire:loading.attr="disabled">Limpiar filtros</button>
        </div>
        @if($sales)
            <div class="pos-sales-scroll" role="region" aria-label="Listado de ventas" tabindex="0">
                <table>
                    <thead><tr>
                        @foreach($columns as $field => $label)
                            <th scope="col" aria-sort="{{ $field === $sort ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}">
                                <button type="button" class="ui-table-sort" wire:click="sortBy('{{ $field }}')" wire:loading.attr="disabled">
                                    {{ $label }} <span aria-hidden="true">{{ $field !== $sort ? '↕' : ($direction === 'asc' ? '▲' : '▼') }}</span>
                                </button>
                            </th>
                        @endforeach
                        <th scope="col">Acciones</th>
                    </tr></thead>
                    <tbody>
                        @forelse($sales->items as $sale)
                            @php($paid = $sale->state->value === 'closed')
                            <tr wire:key="session-sale-{{ $sale->id }}">
                                <td><strong>{{ $sale->folio ?? 'Sin folio' }}</strong><small title="{{ $sale->id }}">#{{ substr($sale->id, -8) }}</small></td>
                                <td>{{ str_replace('T', ' ', substr($sale->createdAt, 0, 19)) }}</td>
                                <td>{{ $sale->type->value === 'table' ? 'Mesa' : 'Mostrador' }}</td>
                                <td><span class="pos-badge">{{ $states[$sale->state->value] }}</span></td>
                                <td>{{ $sale->closedAt ? str_replace('T', ' ', substr($sale->closedAt, 0, 19)) : '—' }}</td>
                                <td class="pos-money">{{ '$'.\Modules\Core\Contracts\DecimalDisplay::format($sale->total, true) }}</td>
                                <td>
                                    <button type="button" wire:click="selectSale('{{ $sale->id }}')" data-pos-selection="{{ $sale->id }}" wire:loading.attr="disabled">
                                        {{ $paid ? 'Consultar' : (in_array($sale->state->value, ['open', 'paused'], true) ? 'Ir al TPV' : 'Ver detalle') }}
                                    </button>
                                    @if($paid && $sale->folio && in_array('tickets.view', $actor->permissions, true))
                                        <a class="ui-button ui-button--secondary" href="{{ route('tickets.preview', ['id' => $sale->id]) }}" aria-label="Ver ticket {{ $sale->folio }}">Ver ticket</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7">{{ $counterState === 'paused' ? 'No hay ventas pausadas con estos filtros.' : 'No hay ventas para esta consulta.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pos-row pos-spaced">
                <span role="status">{{ \Modules\Core\Contracts\IntegerDisplay::format($sales->total) }} ventas · Horarios en UTC</span>
                <label>Filas por página
                    <select wire:model.live.number="salesSize">
                        @foreach([10, 25, 50, 100] as $size)<option value="{{ $size }}">{{ $size }}</option>@endforeach
                    </select>
                </label>
                @include('sales::partials.pagination', ['total'=>$sales->total, 'size'=>$salesSize, 'page'=>$salesPage, 'target'=>'salesPage', 'label'=>'ventas'])
            </div>
        @endif
    @elseif(!$intentPending)
        <p class="pos-empty">@if($counterState === 'paused')No hay ventas pausadas disponibles. @endif Abre una caja para consultar las ventas de la sesión.</p>
    @endif
</section>
