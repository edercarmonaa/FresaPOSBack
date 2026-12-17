@extends('layouts.app')
@section('pageTitle', 'Administración de accesos')
@section('mainClass', 'ui-auth-page')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ui/auth.css') }}">
@endpush
@section('content')
    <header class="ui-auth-card">
    <h1 class="ui-auth-title">Seguridad</h1>
    <div class="ui-auth-actions">
        @can('users.status')<a class="ui-button ui-button--secondary" href="{{ route('admin.users') }}">Buscar empleado</a>@endcan
        @can('audit.view')<a class="ui-button ui-button--secondary" href="{{ route('audit.activity') }}">Actividad y auditoría</a>@endcan
    </div>
    </header>
    <livewire:auth.sessions :employee="request()->query('employee')" />
    <a href="{{ route('auth.account') }}">Volver a tu acceso</a>
@endsection
