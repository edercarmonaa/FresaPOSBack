@php
    $modules = ['users'=>'Usuarios','roles'=>'Roles','sales'=>'Ventas','catalog'=>'Catálogo','cash'=>'Caja','tickets'=>'Tickets',
        'reports'=>'Reportes','notifications'=>'Notificaciones','settings'=>'Configuración','audit'=>'Auditoría','devices'=>'Dispositivos','system'=>'Sistema'];
    $labels = config('users.permission_labels', []);
@endphp
<div class="directory permission-directory" role="region" aria-label="Permisos efectivos" tabindex="0">
    <table>
        <thead>
            <tr>
                @foreach(['Módulo', 'Permiso', 'Procedencia'] as $heading)
                    <th scope="col" aria-sort="none">
                        <button type="button" data-permission-sort>{{ $heading }} <span aria-hidden="true">↕</span></button>
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($person->permissions as $permission)
                @php($module = explode('.', $permission)[0])
                <tr>
                    <td><x-ui.badge tone="info">{{ $modules[$module] ?? $module }}</x-ui.badge></td>
                    <td><strong>{{ $labels[$permission] ?? $permission }}</strong><span class="permission-code">{{ $permission }}</span></td>
                    <td>
                        @foreach($sources[$permission] ?? [] as $source)
                            <x-ui.badge>{{ $source }}</x-ui.badge>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">Sin permisos efectivos.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
