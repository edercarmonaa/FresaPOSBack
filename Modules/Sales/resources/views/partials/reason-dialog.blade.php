@php($activating = (bool) ($frozen['is_active'] ?? false))
@php($title = match ($action) {
    'create' => 'Nuevo motivo',
    'update' => 'Editar motivo',
    default => $activating ? 'Activar motivo' : 'Desactivar motivo',
})
<x-ui.dialog id="sales-reason-dialog" :title="$title" class="ui-reasons-dialog" data-reasons-dialog wire:ignore.self>
    <x-slot:close>
        <x-ui.button variant="secondary" wire:click="closeForm" wire:loading.attr="disabled" data-reasons-cancel aria-label="Cerrar {{ $title }}"><x-ui.icon name="close" /></x-ui.button>
    </x-slot:close>
    <form wire:submit="save" class="ui-reasons-form" aria-label="Formulario de motivo">
        <div class="ui-reasons-dialog-fields">
            @if($status)<p role="status" class="ui-reasons-status">{{ $status }}</p>@endif
            @if($errors->any())
                <div role="alert" tabindex="-1" class="ui-reasons-errors" id="reason-dialog-errors"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            @if($action === 'status')
                <p>Confirma {{ $activating ? 'activar' : 'desactivar' }} el motivo <strong>{{ $name }}</strong>. Las operaciones históricas no se modifican.</p>
            @else
                <fieldset @disabled($submitted)>
                    <label class="ui-field" for="reason-code">Código estable
                        <input class="ui-input" id="reason-code" wire:model="code" maxlength="64" @disabled($action !== 'create') autocomplete="off"
                            @if($errors->has('code')) aria-invalid="true" aria-describedby="reason-dialog-errors" @endif>
                    </label>
                    <label class="ui-field" for="reason-operation">Operación
                        <select class="ui-select" id="reason-operation" wire:model="operation" @disabled($action !== 'create')
                            @if($errors->has('operation')) aria-invalid="true" aria-describedby="reason-dialog-errors" @endif>
                            <option value="sale_item_removal">Retirar producto</option><option value="sale_cancellation">Cancelar venta no pagada</option>
                        </select>
                    </label>
                    <label class="ui-field ui-reasons-wide" for="reason-name">Nombre
                        <input class="ui-input" id="reason-name" wire:model="name" maxlength="150" required
                            @if($errors->has('name')) aria-invalid="true" aria-describedby="reason-dialog-errors" @endif>
                    </label>
                    <label class="ui-field ui-reasons-wide" for="reason-description">Descripción opcional
                        <textarea class="ui-textarea" id="reason-description" wire:model="description" maxlength="500" rows="3"
                            @if($errors->has('description')) aria-invalid="true" aria-describedby="reason-dialog-errors" @endif></textarea>
                    </label>
                    <label class="ui-field" for="reason-order">Orden
                        <input class="ui-input" id="reason-order" wire:model="displayOrder" type="number" min="0" max="2147483647" required
                            @if($errors->has('display_order')) aria-invalid="true" aria-describedby="reason-dialog-errors" @endif>
                    </label>
                </fieldset>
                <p class="ui-reasons-help">{{ $action === 'create' ? 'El motivo se crea activo. Su código y su operación quedan fijos.' : 'El código y la operación son permanentes.' }} Los cambios solo se aplican a operaciones nuevas.</p>
            @endif
        </div>
        <div class="ui-reasons-dialog-actions">
            @if($submitted)
                <x-ui.button variant="secondary" wire:click="queryOperation" wire:loading.attr="disabled">Consultar estado de la operación</x-ui.button>
            @endif
            <x-ui.button variant="secondary" wire:click="closeForm" wire:loading.attr="disabled">Cancelar</x-ui.button>
            <x-ui.button type="submit" :variant="$action === 'status' && !$activating ? 'danger' : 'primary'"
                wire:confirm="¿Confirmas este cambio del catálogo de motivos?" wire:loading.attr="disabled">
                {{ match ($action) { 'create' => 'Crear motivo', 'update' => 'Guardar cambios', default => $activating ? 'Activar motivo' : 'Desactivar motivo' } }}
            </x-ui.button>
        </div>
    </form>
</x-ui.dialog>
