@extends('layouts.app')
@section('pageTitle', 'Motivos autorizados')
@section('mainClass', 'ui-reasons-page')
<x-ui.admin-assets />
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ui/reasons.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('js/ui/reasons.js') }}" defer></script>
@endpush
@section('content')
    <livewire:sales.reasons />
@endsection
