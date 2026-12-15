@extends('layouts.app')
@section('pageTitle', 'Cambiar contraseña')
@section('mainClass', 'ui-auth-page ui-account-password')
@include('auth::partials.account-assets')

@section('content')
    <header class="account-heading">
        <p class="account-eyebrow">Administración / Seguridad</p>
        <h1 class="ui-auth-title">Cambiar contraseña</h1>
        <p class="account-muted">Actualiza tu contraseña completa de acceso.</p>
    </header>
    <section class="ui-auth-card account-password-card" aria-label="Cambio de contraseña">
        @if($errors->any())
            <ul class="ui-auth-errors" id="password-errors" role="alert" tabindex="-1" autofocus>
                @foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach
            </ul>
        @endif
        @include('auth::partials.password-form', ['prefix'=>'standalone-password', 'modal'=>false])
    </section>
    <footer class="account-identity-actions">
        <h2>Finalizar el acceso actual</h2>
        <form method="POST" action="{{ route('auth.web.logout') }}">
            @csrf
            <x-ui.button type="submit" variant="secondary"><x-ui.icon name="logout" />Cerrar sesión</x-ui.button>
        </form>
    </footer>
@endsection
