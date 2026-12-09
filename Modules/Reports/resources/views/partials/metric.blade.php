@php
    $metricValue = $data->totals[$key];
    $metricMoney = is_string($metricValue) && preg_match('/\A-?[0-9]+\.[0-9]+\z/', $metricValue);
    $difference = in_array($key, ['closing_differences', 'reconciliation_difference', 'difference'], true);
    $hasDifference = $difference && $metricValue !== null && trim((string) $metricValue, '-0.') !== '';
    $negativeDifference = $hasDifference && str_starts_with((string) $metricValue, '-');
@endphp
<div data-report-metric="{{ $key }}" class="report-metric {{ ($inList??false) ? 'report-metric-row' : '' }} {{ $hasDifference ? ($negativeDifference ? 'report-metric--negative' : 'report-metric--attention') : '' }}">
    <dt>{{ $metricLabels[$key]??$presentation::METRICS[$key]??'Indicador' }}</dt>
    <dd><span class="report-metric-value">@if($metricMoney && (($commercial??false) || ($cashUi??false)) && str_starts_with($metricValue,'-'))-<span class="report-currency">$</span>{{ substr($presentation::metric($metricValue),1) }}@else @if($metricMoney)<span class="report-currency">$</span>@endif{{ $presentation::metric($metricValue) }}@endif</span>
    @if($hasDifference)<span class="report-metric-note"><x-ui.icon name="warning" />{{ $key==='closing_differences' ? ($negativeDifference ? 'Faltante · Requiere revisión' : 'Sobrante · Requiere revisión') : 'Diferencia · Requiere revisión' }}</span>@endif</dd>
    @if(($comparisonValue??null)!==null)
        <dd class="report-metric-bar" aria-hidden="true"><svg class="report-comparison-bar" viewBox="0 0 {{ $comparisonMax }} 1" preserveAspectRatio="none"><rect width="{{ $comparisonValue }}" height="1" fill="currentColor" /></svg></dd>
    @endif
</div>
