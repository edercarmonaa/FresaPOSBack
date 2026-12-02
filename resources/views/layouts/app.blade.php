<!DOCTYPE html>
<html lang="es" class="ui-root">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <script src="{{ asset('js/ui/theme.js') }}"></script>
    <link rel="preload" href="{{ asset('fonts/ui/InterVariable.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/ui/tailwind.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui/layouts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui/accessibility.css') }}">
    <script src="{{ asset('js/ui/layout.js') }}" defer></script>
    <link rel="stylesheet" href="{{ asset('css/ui/table-sorting.css') }}">
    <script src="{{ asset('js/ui/table-sorting.js') }}" defer></script>
    @stack('styles')
    @livewireStyles
</head>
@php
    $uiContext = request()->routeIs('sales.pos') ? 'pos' : (request()->routeIs('login', 'auth.password') ? 'auth' : 'admin');
    $uiNavigation = view('layouts.partials.navigation')->render();
    $uiHasNavigation = trim($uiNavigation) !== '';
@endphp
<body class="ui-page" data-ui-context="{{ $uiContext }}">
    <a class="ui-skip-link" href="#ui-main">Saltar al contenido</a>
    @include('layouts.partials.header')
    @if ($uiHasNavigation)
        <div class="ui-navigation" id="ui-navigation" role="navigation" aria-label="Menú principal">
            {!! $uiNavigation !!}
        </div>
    @endif
    <div class="ui-shell">
        <main id="ui-main" tabindex="-1" class="ui-content {{ $uiContext === 'pos' ? 'ui-legacy-light' : '' }} @yield('mainClass', 'mx-auto max-w-4xl p-8')">
            @yield('content')
        </main>
    </div>
    @include('layouts.partials.preferences')
    @livewireScripts
    @stack('scripts')
</body>
</html>
