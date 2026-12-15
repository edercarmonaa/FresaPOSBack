@extends('layouts.app')
@section('pageTitle', 'Caja')
@section('mainClass', 'ui-cash-page')
<x-ui.admin-assets />
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ui/cash.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('js/ui/cash-tabs.js') }}" defer></script>
    <script src="{{ asset('js/ui/cash-opening.js') }}" defer></script>
    <script src="{{ asset('js/ui/cash-history.js') }}" defer></script>
    <script src="{{ asset('js/ui/cash-movements.js') }}" defer></script>
    <script src="{{ asset('js/ui/cash-count.js') }}" defer></script>
@endpush
@section('content')
    <livewire:cash.desk />
@endsection
