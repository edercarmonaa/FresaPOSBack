@extends('layouts.app')
@section('pageTitle', 'Iniciar sesión')
@section('mainClass', 'ui-auth-page ui-login-page')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ui/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui/login.css') }}">
@endpush
@section('content')
    <aside class="login-brand-panel" aria-label="Acerca de FresaPOS">
        <p class="login-brand-label">FresaPOS · Gestión comercial</p>
        <h2>Tu negocio,<br>bajo control.</h2>
        <p class="login-brand-intro">Organiza tus operaciones comerciales desde un mismo lugar.</p>
        <ul class="login-capabilities">
            <li><x-ui.icon name="receipt" /><span>Punto de venta</span></li>
            <li><x-ui.icon name="cash-register" /><span>Control de caja</span></li>
            <li><x-ui.icon name="package" /><span>Gestión de catálogo</span></li>
            <li><x-ui.icon name="chart" /><span>Reportes comerciales</span></li>
        </ul>
    </aside>
    <div class="ui-auth-card ui-auth-login">
        <p class="ui-auth-eyebrow">Acceso al sistema</p>
        <h1 class="ui-auth-title">Bienvenido</h1>
        <p class="ui-auth-intro">Inicia sesión en FresaPOS con tu nombre de usuario y contraseña.</p>
        <livewire:auth.login />
    </div>
@endsection
