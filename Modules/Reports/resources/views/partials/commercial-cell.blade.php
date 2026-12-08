@php($cellValue=$presentation::value($item[$key]??null,$type,$data->timezone))
@if($key==='share')
    <span class="report-share-value" data-commercial-wrap>{{ $cellValue }}@if(($item[$key]??null)!==null)<span data-commercial-decoration aria-hidden="true">%</span>@endif</span>
    @if(isset($item[$key]) && preg_match('/\A(?:[0-9]{1,2}(?:\.[0-9]+)?|100(?:\.0+)?)\z/',(string)$item[$key]) && ($data->report!=='payments' || $paymentDistributionValid))<svg data-commercial-decoration @if($data->report==='payments') data-payment-share @endif class="report-participation-bar" aria-hidden="true" viewBox="0 0 100 1" preserveAspectRatio="none"><rect width="{{ $item[$key] }}" height="1" fill="currentColor" /></svg>@endif
@elseif(in_array($key,['status','type'],true) && isset($item[$key]) && in_array($item[$key],$key==='status'?['open','paused','cancelled','closed','reopened']:['counter','table'],true))
    <span class="report-state report-state--{{ $item[$key] }}" data-commercial-wrap>{{ $cellValue }}</span>
@else
    {{ $type==='money' && str_starts_with($cellValue,'$-') ? '-$'.substr($cellValue,2) : $cellValue }}
@endif
