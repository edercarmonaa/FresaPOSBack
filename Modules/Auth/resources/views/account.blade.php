@extends('layouts.app')
@section('pageTitle', 'Mi cuenta')
@section('mainClass', 'ui-auth-page ui-account-center')
<x-ui.admin-assets />
@include('auth::partials.account-assets')

@section('content')
    @php($tabs = [
        'identity' => ['Mi cuenta', 'account'],
        'security' => ['Seguridad', 'settings'],
        'terminal' => ['Terminal', 'monitor'],
        'sessions' => ['Sesiones', 'users'],
    ])
    <div class="account-center" data-account-center>
        <header class="account-heading">
            <p class="account-eyebrow">Administración / Mi cuenta</p>
            <h1 class="ui-auth-title">Centro de cuenta y seguridad</h1>
            <p class="account-muted">Gestiona tus credenciales, terminal y accesos.</p>
            <div class="account-navigation" role="tablist" aria-label="Mi cuenta y seguridad">
                @foreach($tabs as $key => [$label, $icon])
                    <button class="account-tab" id="account-tab-{{ $key }}" type="button" role="tab"
                        aria-controls="account-{{ $key }}-panel" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        tabindex="{{ $loop->first ? '0' : '-1' }}" data-account-tab="{{ $key }}">
                        <x-ui.icon :name="$icon" /><span>{{ $label }}</span>
                    </button>
                @endforeach
            </div>
        </header>
        @if(session('status'))
            <p class="ui-auth-status account-feedback" role="status">{{ session('status') }}</p>
        @endif
        @if($errors->any())
            <ul class="ui-auth-errors" data-account-errors id="account-errors" autofocus role="alert" tabindex="-1">
                @foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach
            </ul>
        @endif
        <section id="account-identity-panel" class="account-panel ui-auth-card" role="tabpanel" aria-labelledby="account-tab-identity" tabindex="0">
            <div class="account-identity">
                @php($initials = collect(preg_split('/\s+/u', trim($identity->name), -1, PREG_SPLIT_NO_EMPTY))->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode(''))
                <span class="account-avatar" aria-hidden="true">{{ $initials }}</span>
                <div class="account-identity-content">
                    <p class="account-muted">Empleado activo</p>
                    <h2 class="account-name">{{ $identity->name }}</h2>
                    <p class="account-muted">Usuario <strong>{{ $identity->username }}</strong></p>
                    <div class="account-roles" aria-label="Roles">@foreach($identity->roles as $role)<span>{{ $role }}</span>@endforeach</div>
                </div>
            </div>
            <div class="account-identity-actions">
                @can('users.view')<a class="account-admin-link" href="{{ route('auth.admin') }}"><x-ui.icon name="users" />Acceso administrativo</a>@endcan
                <form method="POST" action="{{ route('auth.web.logout') }}">
                    @csrf
                    <x-ui.button type="submit" variant="secondary"><x-ui.icon name="logout" />Cerrar sesión</x-ui.button>
                </form>
            </div>
        </section>
        <section id="account-security-panel" class="account-panel" role="tabpanel" aria-labelledby="account-tab-security" tabindex="0" hidden>
            <div class="account-operation-grid">
                @include('auth::partials.account-operation', ['operation' => 'password', 'icon' => 'settings', 'title' => 'Contraseña', 'description' => 'Actualiza la contraseña que usas para iniciar sesión.', 'action' => 'Cambiar contraseña'])
                @include('auth::partials.account-operation', ['operation' => 'pin', 'icon' => 'account', 'title' => 'PIN personal', 'description' => 'Configura el PIN de 4 a 6 dígitos que usas para cambiar de empleado.', 'action' => 'Configurar PIN'])
                @include('auth::partials.account-operation', ['operation' => 'disable-pin', 'icon' => 'warning', 'title' => 'Deshabilitar PIN', 'description' => 'Impide iniciar un cambio de empleado con tu PIN actual.', 'action' => 'Deshabilitar PIN', 'danger' => true])
            </div>
        </section>
        <section id="account-terminal-panel" class="account-panel" role="tabpanel" aria-labelledby="account-tab-terminal" tabindex="0" hidden>
            <p class="account-muted account-panel-intro">El cambio de empleado requiere una sesión de terminal autorizada. El acceso administrativo requiere contraseña completa.</p>
            <div class="account-operation-grid account-operation-grid--terminal">
                @can('cash.open')
                    @include('auth::partials.account-operation', ['operation' => 'authorize-terminal', 'icon' => 'monitor', 'title' => 'Autorizar terminal', 'description' => 'Habilita esta sesión para el cambio de empleado.', 'action' => 'Autorizar terminal'])
                @endcan
                @include('auth::partials.account-operation', ['operation' => 'employee', 'icon' => 'users', 'title' => 'Cambiar empleado', 'description' => 'Continúa con el nombre de usuario y PIN personal del empleado entrante.', 'action' => 'Cambiar empleado'])
            </div>
        </section>
        <section id="account-sessions-panel" class="account-panel" role="tabpanel" aria-labelledby="account-tab-sessions" tabindex="0" hidden>
            <livewire:auth.sessions />
        </section>
        @include('auth::partials.account-dialogs')
    </div>
@endsection
