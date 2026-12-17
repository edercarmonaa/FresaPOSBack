@extends('layouts.app')
@section('pageTitle','Ficha de usuario')
@section('content')
<x-ui.management :title="$person->name" :description="$person->username.' · '.($person->isActive?'Activo':'Inactivo').' · '.($person->mustChangePassword?'Cambio de contraseña pendiente':'Contraseña establecida')">
    <nav>
        <a class="ui-button ui-button--secondary" href="{{ route('admin.users') }}">Volver a usuarios</a>
        @can('users.status')<a class="ui-button ui-button--secondary" href="{{ route('auth.admin',['employee'=>$person->id]) }}">Ver sesiones</a>@endcan
    </nav>
    @can('users.update')
        <article>
            <h2>Datos del empleado</h2>
            <form method="post" action="{{ route('admin.change',[$person->id,'profile']) }}">
                @csrf
                @include('users::profile')
                <div><x-ui.button type="submit">Guardar cambios</x-ui.button></div>
            </form>
        </article>
    @endcan
    <article>
        <h2>Roles asignados</h2>
        <p>{{ implode(', ',$person->roles) ?: 'Sin roles' }}</p>
        @if(auth()->id()!==$person->id)
            @can('users.roles.assign')
                <div class="actions">
                    @foreach($roles as $role)
                        @php($has = in_array($role['name'],$person->roles,true))
                        <form method="post" action="{{ route('admin.change',[$person->id,$has?'remove':'assign']) }}">
                            @csrf
                            <input type="hidden" name="role" value="{{ $role['name'] }}">
                            <x-ui.button type="submit" variant="secondary">{{ $has?'Retirar':'Asignar' }} · {{ $role['label'] }}</x-ui.button>
                        </form>
                    @endforeach
                </div>
            @endcan
        @endif
    </article>
    @can('roles.view')
        <details><summary>Permisos efectivos ({{ count($person->permissions) }})</summary>
            @forelse($person->permissions as $permission)
                <p>{{ config('users.permission_labels', [])[$permission] ?? $permission }} ({{ $permission }}) · {{ implode(', ',$sources[$permission] ?? []) }}</p>
            @empty <p>Sin permisos efectivos.</p> @endforelse
        </details>
    @endcan
    @if(auth()->id()!==$person->id)
        @can('users.password.reset')
            <details @if($errors->has('password')) open @endif><summary>Restablecer contraseña</summary>
                <form method="post" action="{{ route('admin.change',[$person->id,'password']) }}">
                    @csrf
                    @include('users::password')
                    <p>Se revocarán las sesiones y los tokens del empleado y se deshabilitará su PIN.</p>
                    <div><x-ui.button type="submit" variant="danger">Restablecer contraseña</x-ui.button></div>
                </form>
            </details>
        @endcan
    @endif
    @can('users.status')
        <details><summary>{{ $person->isActive?'Desactivar':'Activar' }} usuario</summary>
            <form method="post" action="{{ route('admin.change',[$person->id,'status']) }}">
                @csrf
                <input type="hidden" name="active" value="{{ (int)!$person->isActive }}">
                <p>{{ $person->isActive?'Se revocarán los accesos del empleado.':'El empleado podrá volver a iniciar sesión.' }}</p>
                <div><x-ui.button type="submit" :variant="$person->isActive?'danger':'primary'">{{ $person->isActive?'Confirmar desactivación':'Confirmar activación' }}</x-ui.button></div>
            </form>
        </details>
    @endcan
</x-ui.management>
@endsection
