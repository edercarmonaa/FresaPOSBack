@extends('layouts.app')
@section('pageTitle', 'Productos')
@section('mainClass', 'ui-catalog-page')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ui/catalog.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('js/ui/catalog-modal.js') }}" defer></script>
@endpush
@section('content')
    <x-ui.admin-assets />
    <h1 class="ui-catalog-title">Productos</h1>
    <livewire:catalog.products />
@endsection
