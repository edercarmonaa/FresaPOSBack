<div class="report-date-fields">
    <label data-report-date-field @if($selectedPeriod!=='custom') hidden @endif>Desde<input class="ui-input" type="date" name="from" value="{{ $filters['from'] }}" data-report-date required @disabled($selectedPeriod!=='custom')></label>
    <label data-report-date-field @if($selectedPeriod!=='custom') hidden @endif>Hasta<input class="ui-input" type="date" name="until" value="{{ $filters['until'] }}" data-report-date required @disabled($selectedPeriod!=='custom')></label>
</div>
