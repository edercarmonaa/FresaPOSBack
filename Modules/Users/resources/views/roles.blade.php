@extends('layouts.app')
@section('pageTitle','Roles y permisos')
@section('content')
<x-ui.management title="Roles y permisos" description="Selecciona un rol para consultar sus capacidades. Los cambios afectan a todos los empleados con ese rol.">
    @php($labels = config('users.permission_labels', []))
    <nav aria-label="Roles">
        @foreach($roles as $role)
            <a class="ui-button ui-button--{{ $selected->name===$role['name']?'primary':'secondary' }}" @if($selected->name===$role['name']) aria-current="page" @endif href="{{ route('admin.roles',['role'=>$role['name']]) }}">{{ $role['label'] }}</a>
        @endforeach
    </nav>
    <h2>{{ $selected->label }} · {{ count($assigned) }} de {{ $groups->flatten()->count() }} permisos</h2>
    <form method="post" action="{{ route('admin.save',$selected->name) }}">
        @csrf
        <div class="grid-list">
            @foreach($groups as $group=>$permissions)
                <article>
                    <h2>{{ ['users'=>'Usuarios','roles'=>'Roles','sales'=>'Ventas','catalog'=>'Catálogo','cash'=>'Caja','tickets'=>'Tickets','reports'=>'Reportes','notifications'=>'Notificaciones','settings'=>'Configuración','audit'=>'Auditoría','devices'=>'Dispositivos','system'=>'Sistema'][$group] ?? $group }}</h2>
                    @foreach($permissions as $permission)
                        @php($protected = $selected->name==='admin' && in_array($permission,config('users.security.protected_admin_permissions'),true))
                        @if($protected)<input type="hidden" name="permissions[]" value="{{ $permission }}">@endif
                        <label class="check"><input type="checkbox" name="permissions[]" value="{{ $permission }}" @checked(in_array($permission,$assigned,true)) @disabled($protected || !auth()->user()->can('roles.permissions.manage'))>
                            <span>{{ $labels[$permission] ?? $permission }} {{ $protected?'· Protegido':'' }}
                                <span class="permission-code">{{ $permission }}</span>
                            </span>
                        </label>
                    @endforeach
                </article>
            @endforeach
        </div>
        @can('roles.permissions.manage')
            <article>
                <label class="check"><input type="checkbox" name="reviewed" value="1" required>Confirmo los permisos de {{ $selected->label }}</label>
                <div><x-ui.button type="submit">Guardar permisos</x-ui.button></div>
            </article>
        @endcan
    </form>
</x-ui.management>
@endsection
