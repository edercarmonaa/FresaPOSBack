<x-ui.pagination label="Paginación">
    <x-slot:summary>{{ \Modules\Core\Contracts\IntegerDisplay::format($pagination['from'] ?? 0) }}–{{ \Modules\Core\Contracts\IntegerDisplay::format($pagination['to'] ?? 0) }} de {{ \Modules\Core\Contracts\IntegerDisplay::format($pagination['total']) }} · Página {{ \Modules\Core\Contracts\IntegerDisplay::format($pagination['current_page']) }} de {{ \Modules\Core\Contracts\IntegerDisplay::format($pagination['last_page']) }}</x-slot:summary>
    <x-ui.button variant="secondary" type="button" wire:click="gotoPage({{ max(1, $page - 1) }})" wire:loading.attr="disabled" :disabled="$page <= 1">Anterior</x-ui.button>
    <x-ui.button variant="secondary" type="button" wire:click="gotoPage({{ $page + 1 }})" wire:loading.attr="disabled" :disabled="$page >= $pagination['last_page']">Siguiente</x-ui.button>
@if($showPageSize ?? false)<label>Por página<x-ui.select wire:model.live="perPage">@foreach([10,25,50,100] as $size)<option value="{{ $size }}">{{ $size }}</option>@endforeach</x-ui.select></label>@endif
</x-ui.pagination>
