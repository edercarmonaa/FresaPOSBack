<div class="report-empty report-commercial-empty" data-commercial-empty>
    <x-ui.icon :name="match($data->report){'products'=>'package','payments'=>'receipt',default=>'search'}" />
    <strong>{{ match($data->report){'sales'=>'Sin operaciones de venta','products'=>'Sin productos vendidos',default=>'Sin aplicaciones de pago'} }}</strong>
    <p>{{ match($data->report){'sales'=>'No se encontraron operaciones de venta para los filtros seleccionados.','products'=>'No se encontraron productos vendidos para el período consultado.',default=>'No se encontraron aplicaciones de pago para los filtros seleccionados.'} }}</p>
    <span>Revisa los filtros existentes o usa Limpiar para consultar nuevamente.</span>
</div>
