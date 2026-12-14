@extends('layouts.app')
@section('pageTitle', 'Cambiar contraseña')
@section('mainClass', 'ui-auth-page ui-account-password')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ui/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui/account-center.css') }}">
@endpush
@section('content')
    <header class="account-heading"><p class="account-eyebrow">Administración / Seguridad</p><h1 class="ui-auth-title">Cambiar contraseña</h1><p class="account-muted">Actualiza tu contraseña completa de acceso.</p></header>
    <section class="ui-auth-card account-password-card" aria-label="Cambio de contraseña">
        <p class="account-password-requirements">Utiliza una contraseña nueva de al menos ocho caracteres, con mayúscula, minúscula, número y símbolo.</p>
        @if ($errors->any())<ul id="password-errors" class="ui-auth-errors" role="alert" tabindex="-1" autofocus>@foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>@endif
        <form class="ui-auth-form" method="POST" action="{{ route('auth.password.update') }}">
            @csrf
            <label>Contraseña actual<input class="ui-auth-input" name="current_password" aria-invalid="{{ $errors->has('current_password') ? 'true' : 'false' }}" @if($errors->has('current_password')) aria-describedby="password-errors" @endif type="password" autocomplete="current-password" required></label>
            <label>Contraseña nueva<input class="ui-auth-input" name="password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" @if($errors->has('password')) aria-describedby="password-errors" @endif type="password" autocomplete="new-password" required></label>
            <label>Confirma la nueva contraseña<input class="ui-auth-input" name="password_confirmation" aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}" @if($errors->has('password_confirmation')) aria-describedby="password-errors" @endif type="password" autocomplete="new-password" required></label>
            <button type="submit" class="ui-button ui-button--primary">Guardar contraseña</button>
        </form>
    </section>
    <footer class="account-logout"><div><h2>Finalizar el acceso actual</h2></div><form class="ui-auth-form" method="POST" action="{{ route('auth.web.logout') }}">@csrf<button type="submit" class="ui-button ui-button--secondary account-sensitive"><x-ui.icon name="logout" />Cerrar sesión</button></form></footer>
@endsection
