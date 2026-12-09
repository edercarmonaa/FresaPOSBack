@php($dateParts=[])
@if(preg_match('/\A([0-9]{4}-[0-9]{2}-[0-9]{2})[T ]([0-9]{2}:[0-9]{2}:[0-9]{2}(?:\.[0-9]+)?)(?:Z)?\z/',(string)$timestamp,$dateParts))
    <time class="account-session-date" datetime="{{ $timestamp }}"><span>{{ $dateParts[1] }}</span><span>{{ $dateParts[2] }} UTC</span><span class="sr-only">Valor original: {{ $timestamp }}</span></time>
@else
    {{ $timestamp }}
@endif
