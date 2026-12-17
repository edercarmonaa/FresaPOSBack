@extends('layouts.app')
@section('pageTitle','Ficha de usuario')
@section('content')
<x-ui.management :title="$person->name" :description="$person->username.' · '.($person->isActive?'Activo':'Inactivo').' · '.($person->mustChangePassword?'Cambio de contraseña pendiente':'Contraseña establecida')">
    <nav>
        <a class="ui-button ui-button--secondary" href="{{ route('admin.users') }}">Volver a usuarios</a>
        @can('users.status')<a class="ui-button ui-button--secondary" href="{{ route('auth.admin',['employee'=>$person->id]) }}">Ver sesiones</a>@endcan
    </nav>
    @can('roles.view')
        <div class="employee-tabs" role="tablist" aria-label="Ficha del usuario">
            <button type="button" role="tab" id="employee-tab" aria-controls="employee-panel" aria-selected="true">Datos del empleado</button>
            <button type="button" role="tab" id="permissions-tab" aria-controls="permissions-panel" aria-selected="false" tabindex="-1">
                Permisos efectivos <x-ui.badge tone="info">{{ count($person->permissions) }}</x-ui.badge>
            </button>
        </div>
    @endcan
    <article id="employee-panel" class="employee-panel" @can('roles.view') role="tabpanel" aria-labelledby="employee-tab" @endcan>
        <section>
            <h2>Datos del empleado</h2>
            @can('users.update')
                <form method="post" action="{{ route('admin.change',[$person->id,'profile']) }}">
                    @csrf
                    @include('users::profile')
                    <div><x-ui.button type="submit">Guardar cambios</x-ui.button></div>
                </form>
            @else
                <p>{{ $person->name }} · {{ $person->username }}</p>
            @endcan
        </section>
        <section>
            <h2>Roles asignados</h2>
            <div class="actions">
                @forelse($person->roles as $roleName)
                    <x-ui.badge tone="info">{{ collect($roles)->firstWhere('name',$roleName)['label'] ?? $roleName }}</x-ui.badge>
                @empty <p>Sin roles asignados.</p> @endforelse
            </div>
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
        </section>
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
            <details><summary>{{ $person->isActive?'Desactivar':'Activar' }} empleado</summary>
                <form method="post" action="{{ route('admin.change',[$person->id,'status']) }}">
                    @csrf
                    <input type="hidden" name="active" value="{{ (int)!$person->isActive }}">
                    <p>{{ $person->isActive?'Se revocarán los accesos del empleado.':'El empleado podrá volver a iniciar sesión.' }}</p>
                    <div><x-ui.button type="submit" :variant="$person->isActive?'danger':'primary'">{{ $person->isActive?'Confirmar desactivación':'Confirmar activación' }}</x-ui.button></div>
                </form>
            </details>
        @endcan
    </article>
    @can('roles.view')
        <div id="permissions-panel" role="tabpanel" aria-labelledby="permissions-tab" hidden>
            @include('users::effective-permissions')
        </div>
    @endcan
</x-ui.management>
@endsection
