@extends('layouts.app')
@section('mainClass', 'ui-pos-page')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ui/pos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui/pos-finance.css') }}">
@endpush
<x-ui.admin-assets />
@push('scripts')
    <script src="{{ asset('js/ui/pos-workspace.js') }}" defer></script>
@endpush
@section('content')
    <livewire:sales.pos />
@endsection
