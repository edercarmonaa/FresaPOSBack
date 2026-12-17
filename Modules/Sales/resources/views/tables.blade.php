@extends('layouts.app')
@section('pageTitle','Mesas')
@section('content')
<x-ui.management title="Mesas" description="Organiza las mesas del punto de venta. Las posiciones menores aparecen primero.">
    <details @if($table || $errors->any()) open @endif>
        <summary>{{ $table?'Editar mesa':'Crear mesa' }}</summary>
        <form method="post" class="fields" action="{{ route('admin.table.save',$table?->id) }}">
            @csrf
            <label>Nombre de la mesa<input required maxlength="150" name="name" value="{{ old('name',$table?->name) }}"></label>
            <label>Posición<input required type="number" min="0" max="2147483647" name="position" value="{{ old('position',$table?->displayOrder ?? 0) }}"></label>
            @if($table)
                <input type="hidden" name="revision" value="{{ \Modules\Sales\Application\SalesRevision::of($table) }}">
                <label>Estado de la mesa<select name="active"><option value="1">Activa</option><option value="0" @selected(!$table->isActive) @disabled($table->isOccupied)>Inactiva</option></select></label>
            @endif
            <x-ui.button type="submit">{{ $table?'Guardar mesa':'Crear mesa' }}</x-ui.button>
            <a class="ui-button ui-button--secondary" href="{{ route('admin.tables') }}">Cancelar</a>
        </form>
        @if($table?->isOccupied)<p>Libera la venta antes de desactivar esta mesa.</p>@endif
    </details>
    <article>
        <form class="fields" action="{{ route('admin.tables') }}">
            <label>Buscar mesa<input name="q" type="search" maxlength="100" value="{{ request('q') }}"></label>
            <label>Estado<select name="status"><option value="">Todas</option><option value="1" @selected(request('status')==='1')>Activa</option><option value="0" @selected(request('status')==='0')>Inactiva</option></select></label>
            <label>Ocupación<select name="occupied"><option value="">Todas</option><option value="0" @selected(request('occupied')==='0')>Libre</option><option value="1" @selected(request('occupied')==='1')>Ocupada</option></select></label>
            <x-ui.button type="submit">Filtrar</x-ui.button>
            <a class="ui-button ui-button--secondary" href="{{ route('admin.tables') }}">Limpiar</a>
        </form>
    </article>
    <x-ui.directory :page="$page" default="display_order" :columns="['name'=>'Mesa','display_order'=>'Posición','is_active'=>'Estado','is_occupied'=>'Disponibilidad','Acciones']">
        @foreach($page as $row)
            <tr><td>{{ $row->name }}</td><td>{{ $row->displayOrder }}</td><td>{{ $row->isActive?'Activa':'Inactiva' }}</td>
                <td><x-ui.badge :tone="$row->isOccupied?'warning':($row->isActive?'success':'neutral')">{{ $row->isOccupied?'Ocupada':($row->isActive?'Disponible':'Fuera de servicio') }}</x-ui.badge></td>
                <td><a class="ui-button ui-button--secondary" href="{{ request()->fullUrlWithQuery(['edit'=>$row->id]) }}">Editar</a></td>
            </tr>
        @endforeach
    </x-ui.directory>
</x-ui.management>
@endsection
