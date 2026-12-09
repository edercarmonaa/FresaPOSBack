@php
    $cellValue=$presentation::value($item[$key]??null,$type,$data->timezone);
    $cashStates=$data->report==='corrections'?['active','confirmed','unchanged','discarded']:['open','closed'];
    $cashDifference=in_array($data->report,['cash-sessions','cash-reconciliations'],true) && $key==='difference' && isset($item[$key]);
@endphp
@if(($key==='status' && in_array($item[$key]??null,$cashStates,true)) || ($key==='type' && $data->report==='cash-movements' && in_array($item[$key]??null,['cash_in','cash_out'],true)) || ($key==='discount_type' && in_array($item[$key]??null,['fixed','percent'],true)))
    <span class="report-state report-state--{{ $item[$key] }}" data-cash-wrap>{{ $cellValue }}</span>
@elseif($key==='discount_value' && ($item[$key]??null)!==null && in_array($item['discount_type']??null,['fixed','percent'],true))
    <span data-cash-wrap>@if($item['discount_type']==='fixed')<span data-cash-decoration>$</span>@endif{{ $cellValue }}@if($item['discount_type']==='percent')<span data-cash-decoration>%</span>@endif</span>
@elseif($cashDifference)
    <span data-cash-wrap class="report-cash-difference {{ trim((string)$item[$key],'-0.')===''?'':(str_starts_with((string)$item[$key],'-')?'report-cash-difference--negative':'report-cash-difference--attention') }}">{{ str_starts_with($cellValue,'$-') ? '-$'.substr($cellValue,2) : $cellValue }}<span data-cash-decoration class="report-cell-note">{{ trim((string)$item[$key],'-0.')===''?'Sin diferencia':(str_starts_with((string)$item[$key],'-')?'Faltante · Revisar':'Sobrante · Revisar') }}</span></span>
@else
    {{ $type==='money' && str_starts_with($cellValue,'$-') ? '-$'.substr($cellValue,2) : $cellValue }}
@endif
