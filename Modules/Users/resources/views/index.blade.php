@extends('layouts.app')
@section('pageTitle','Usuarios')
@section('content')
<x-ui.management title="Usuarios" description="Busca empleados, consulta sus permisos y administra sus accesos.">
    @can('users.create')
        <details @if($errors->any()) open @endif>
            <summary>Crear usuario</summary>
            <form method="post" action="{{ route('admin.create') }}">
                @csrf
                @include('users::profile')
                @include('users::password')
                <div><x-ui.button type="submit">Crear usuario</x-ui.button></div>
            </form>
        </details>
    @endcan
    <article>
        <form class="fields" action="{{ route('admin.users') }}">
            <label>Buscar empleado<input name="q" type="search" placeholder="Nombre o usuario" maxlength="150" value="{{ request('q') }}"></label>
            <label>Estado<select name="status"><option value="">Todos</option><option value="1" @selected(request('status')==='1')>Activo</option><option value="0" @selected(request('status')==='0')>Inactivo</option></select></label>
            <label>Rol<select name="role"><option value="">Todos</option>@foreach($roles as $key=>$label)<option value="{{ $key }}" @selected(request('role')===$key)>{{ $label }}</option>@endforeach</select></label>
            <x-ui.button type="submit">Filtrar</x-ui.button>
            <a class="ui-button ui-button--secondary" href="{{ route('admin.users') }}">Limpiar</a>
        </form>
    </article>
    <x-ui.directory :page="$page" :columns="['name'=>'Nombre','username'=>'Usuario','Roles','is_active'=>'Estado','Acciones']">
        @foreach($page as $row)
            <tr><td>{{ $row->name }}</td><td>{{ $row->username }}</td><td>{{ $row->roles->pluck('label')->join(', ') ?: 'Sin roles' }}</td>
            <td><x-ui.badge :tone="$row->is_active?'success':'neutral'">{{ $row->is_active?'Activo':'Inactivo' }}</x-ui.badge></td>
            <td><a class="ui-button ui-button--secondary" href="{{ route('admin.user',$row->id) }}">Ver usuario</a></td></tr>
        @endforeach
    </x-ui.directory>
</x-ui.management>
@endsection
