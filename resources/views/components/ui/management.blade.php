@props(['title','description'])
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ui/management.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('js/ui/management.js') }}" defer></script>
@endpush
<section class="management">
    <header><small>Administración</small><h1>{{ $title }}</h1><p>{{ $description }}</p></header>
    @if(session('notice'))<p role="status"><x-ui.badge tone="success">{{ session('notice') }}</x-ui.badge></p>@endif
    @if($errors->any())
        <div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
    @endif
    {{ $slot }}
</section>
