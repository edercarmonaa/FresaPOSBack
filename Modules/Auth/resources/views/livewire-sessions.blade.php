<section id="account-session-list" class="ui-auth-card ui-auth-sessions account-sessions" aria-label="Administración de sesiones">
    <h2 class="ui-auth-subtitle">Administración de sesiones</h2>
    <p class="account-muted">Consulta los accesos y revoca los que ya no necesites.</p>
    @can('users.status')
        <form class="ui-auth-form account-session-query" wire:submit="consult">
            <label>Identificador del usuario (ULID)
                <input class="ui-auth-input" wire:model="userId" maxlength="26" aria-invalid="{{ $errors->has('userId') ? 'true' : 'false' }}" @if($errors->has('userId')) aria-describedby="account-session-user-error" @endif>
            </label>
            <button type="submit" class="ui-button ui-button--primary">Consultar</button>
        </form>
        <p class="account-muted">Déjalo vacío para consultar tus accesos. La consulta de otro usuario requiere autorización.</p>
    @endcan
    <p class="account-session-subject">Usuario consultado: {{ $identity?->name ?? 'Usuario inactivo o eliminado' }}</p>
    @error('userId')<p id="account-session-user-error" role="alert">{{ $message }}</p>@enderror
    @if ($status)<p class="ui-auth-status" role="status">{{ $status }}</p>@endif
    <div class="ui-auth-table" role="region" aria-label="Sesiones de acceso" tabindex="0">
    <table><caption>Accesos del usuario consultado · Fechas en UTC</caption>
        <thead><tr><th scope="col">Acceso</th><th scope="col">Inicio UTC</th><th scope="col">Última actividad UTC</th><th scope="col">Vigencia UTC</th><th scope="col">Estado</th><th scope="col">Acción</th></tr></thead>
        <tbody>@forelse ($sessions as $access)
            <tr wire:key="{{ $access['id'] }}">
                <td>{{ $access['channel'] }} @if ($access['client_name'])· {{ $access['client_name'] }}@endif</td><td>@include('auth::partials.session-date',['timestamp'=>$access['created_at']])</td>
                <td>@include('auth::partials.session-date',['timestamp'=>$access['last_activity_at']])</td><td>@include('auth::partials.session-date',['timestamp'=>$access['expires_at']])</td><td><span class="account-state account-state--{{ $access['state'] }}">{{ ['active' => 'Activo', 'expired' => 'Expirado', 'revoked' => 'Revocado'][$access['state']] }}</span></td>
                <td>@if ($access['state'] === 'active')<button type="button" class="ui-button ui-button--secondary" wire:click="revoke('{{ $access['id'] }}')" wire:confirm="¿Revocar este acceso?">Revocar</button>@endif</td>
            </tr>
        @empty
            <tr><td colspan="6">No hay accesos para mostrar.</td></tr>
        @endforelse</tbody>
    </table>
    </div>
    <div class="account-sensitive-panel"><h3>Administración de accesos</h3><p class="account-muted">Cerrar mis otros accesos conserva únicamente el acceso actual. Revocar todos afecta al usuario consultado y requiere autenticarse nuevamente.</p><div class="ui-auth-actions">
    <button type="button" class="ui-button ui-button--secondary" wire:click="revokeOthers" wire:confirm="¿Cerrar tus demás accesos?">Cerrar mis otros accesos</button>
    <button type="button" class="ui-button ui-button--secondary account-sensitive" wire:click="revokeAll" wire:confirm="¿Revocar todos los accesos del usuario consultado? Deberá autenticarse nuevamente.">Revocar todos</button>
    </div></div>
</section>
