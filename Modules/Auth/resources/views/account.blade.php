@extends('layouts.app')
@section('pageTitle', 'Mi cuenta')
@section('mainClass', 'ui-auth-page ui-account-center')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ui/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui/account-center.css') }}">
@endpush
@section('content')
    <header class="account-heading">
        <p class="account-eyebrow">Administración / Mi cuenta</p>
        <h1 class="ui-auth-title">Centro de cuenta y seguridad</h1>
        <p class="account-muted">Tu identidad, credenciales y administración de accesos.</p>
    </header>
    <section id="account-identity" class="ui-auth-card account-identity" aria-labelledby="account-identity-title">
        <span class="account-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($identity->name,0,1)) }}</span>
        <div class="account-identity-content"><h2 id="account-identity-title" class="account-muted">Empleado activo</h2><p class="account-name">{{ $identity->name }}</p><p class="account-muted">Usuario: <span>{{ $identity->username }}</span></p><div class="account-roles" aria-label="Roles">@foreach($identity->roles as $role)<span>{{ $role }}</span>@endforeach</div></div>
        @can('users.view')<a class="account-admin-link" href="{{ route('auth.admin') }}"><x-ui.icon name="users" />Acceso administrativo</a>@endcan
    </section>
    <div class="account-feedback" data-account-feedback>
        @if (session('status'))<p class="ui-auth-status" role="status">{{ session('status') }}</p>@endif
        @if ($errors->any())<ul id="account-errors" class="ui-auth-errors" role="alert" tabindex="-1" autofocus>@foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>@endif
    </div>
    <nav class="account-navigation" aria-label="Secciones de cuenta y seguridad">
        <a href="#account-identity" data-account-nav>Mi cuenta</a><a href="#account-security" data-account-nav>Seguridad</a><a href="#account-terminal" data-account-nav>Terminal</a><a href="#account-sessions" data-account-nav>Sesiones</a>
    </nav>
    <div class="account-settings-grid">
        <section id="account-security" class="ui-auth-card" aria-labelledby="account-security-title">
            <div class="account-section-heading"><x-ui.icon name="settings" /><h2 id="account-security-title" class="ui-auth-subtitle">Seguridad</h2></div>
            <div class="account-password-link"><div><h3>Contraseña</h3><p class="account-muted">Gestiona tu contraseña completa desde su formulario de seguridad.</p></div><a href="{{ route('auth.password') }}">Cambiar contraseña</a></div>
            <details class="account-setting" data-account-settings @if($errors->any()) open @endif>
                <summary><span><strong>Configurar PIN personal</strong><span class="account-muted">PIN de 4 a 6 dígitos, con confirmación de contraseña.</span></span></summary>
                <form class="ui-auth-form" method="POST" action="{{ route('auth.pin') }}">@csrf
                    <label>Confirma tu contraseña<input class="ui-auth-input" name="current_password" aria-invalid="{{ $errors->has('current_password') ? 'true' : 'false' }}" @if($errors->has('current_password')) aria-describedby="account-errors" @endif type="password" autocomplete="current-password" required></label>
                    <label>PIN nuevo (4 a 6 dígitos)<input class="ui-auth-input" name="pin" aria-invalid="{{ $errors->has('pin') ? 'true' : 'false' }}" @if($errors->has('pin')) aria-describedby="account-errors" @endif type="password" inputmode="numeric" pattern="[0-9]{4,6}" autocomplete="off" required></label>
                    <label>Confirma el PIN<input class="ui-auth-input" name="pin_confirmation" aria-invalid="{{ $errors->has('pin_confirmation') ? 'true' : 'false' }}" @if($errors->has('pin_confirmation')) aria-describedby="account-errors" @endif type="password" inputmode="numeric" autocomplete="off" required></label>
                    <button type="submit" class="ui-button ui-button--primary">Guardar PIN</button>
                </form>
            </details>
            <details class="account-setting account-setting--sensitive" data-account-settings @if($errors->any()) open @endif>
                <summary><span><strong>Deshabilitar PIN</strong><span class="account-muted">Esta operación requiere confirmar tu contraseña.</span></span></summary>
                <form class="ui-auth-form" method="POST" action="{{ route('auth.pin.disable') }}">@csrf<label>Confirma tu contraseña para deshabilitar el PIN <input class="ui-auth-input" name="current_password" aria-invalid="{{ $errors->has('current_password') ? 'true' : 'false' }}" @if($errors->has('current_password')) aria-describedby="account-errors" @endif type="password" autocomplete="current-password" required></label><button type="submit" class="ui-button ui-button--secondary account-sensitive">Deshabilitar PIN</button></form>
            </details>
        </section>
        <section id="account-terminal" class="ui-auth-card" aria-labelledby="account-terminal-title">
            <div class="account-section-heading"><x-ui.icon name="cash-register" /><h2 id="account-terminal-title" class="ui-auth-subtitle">Terminal y acceso operativo</h2></div>
            <p class="account-muted">Requiere una sesión de terminal autorizada. El acceso administrativo requiere contraseña completa.</p>
            @can('cash.open')
            <details class="account-setting" data-account-settings @if($errors->any()) open @endif>
                <summary><span><strong>Autorizar esta sesión como terminal</strong><span class="account-muted">Confirma tu contraseña para ejecutar la autorización.</span></span></summary>
                <form class="ui-auth-form" method="POST" action="{{ route('auth.terminal') }}">@csrf<label>Contraseña <input class="ui-auth-input" name="current_password" aria-invalid="{{ $errors->has('current_password') ? 'true' : 'false' }}" @if($errors->has('current_password')) aria-describedby="account-errors" @endif type="password" autocomplete="current-password" required></label><button type="submit" class="ui-button ui-button--primary">Autorizar terminal</button></form>
            </details>
            @endcan
            <details class="account-setting" data-account-settings @if($errors->any()) open @endif>
                <summary><span><strong>Cambiar empleado</strong><span class="account-muted">Usuario entrante y su PIN personal.</span></span></summary>
                <form class="ui-auth-form" method="POST" action="{{ route('auth.employee') }}">@csrf
                    <label>Usuario entrante <input class="ui-auth-input" name="username" aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}" @if($errors->has('username')) aria-describedby="account-errors" @endif autocomplete="off" required></label>
                    <label>PIN <input class="ui-auth-input" name="pin" aria-invalid="{{ $errors->has('pin') ? 'true' : 'false' }}" @if($errors->has('pin')) aria-describedby="account-errors" @endif type="password" inputmode="numeric" autocomplete="off" required></label>
                    <button type="submit" class="ui-button ui-button--primary">Cambiar empleado</button>
                </form>
            </details>
        </section>
    </div>
    <livewire:auth.sessions />
    <footer class="account-logout"><div><h2>Finalizar el acceso actual</h2><p class="account-muted">Usa el cierre de sesión para terminar este acceso.</p></div><form class="ui-auth-form" method="POST" action="{{ route('auth.web.logout') }}">@csrf<button type="submit" class="ui-button ui-button--secondary account-sensitive"><x-ui.icon name="logout" />Cerrar sesión</button></form></footer>
@endsection
