@php($dateParts = [])
@if(preg_match('/\A([0-9]{4}-[0-9]{2}-[0-9]{2})[T ]([0-9]{2}:[0-9]{2}:[0-9]{2})(?:\.[0-9]+)?Z?\z/', (string) $timestamp, $dateParts))
    <time class="account-session-date" datetime="{{ $timestamp }}" aria-label="{{ $timestamp }} UTC">
        <span aria-hidden="true">{{ \Illuminate\Support\Carbon::parse($dateParts[1], 'UTC')->locale('es')->translatedFormat('j M Y') }}</span>
        <span aria-hidden="true">{{ $dateParts[2] }} UTC</span>
        <span class="sr-only">Valor original: {{ $timestamp }}</span>
    </time>
@else
    {{ $timestamp }}
@endif
