@if(isset($selects[$field]))
    <label>{{ $selectLabels[$field] }}<select class="ui-select" name="{{ $field }}"><option value="">Todos</option>@foreach($selects[$field] as $value=>$label)<option value="{{ $value }}" @selected(($filters[$field]??'')===$value)>{{ $label }}</option>@endforeach</select></label>
@else
    <label>{{ $filterLabels[$field]??$field }}<input class="ui-input" name="{{ $field }}" value="{{ $filters[$field]??'' }}" maxlength="26" placeholder="Opcional"></label>
@endif
