<p class="report-help report-cash-context">
@switch($data->report)
    @case('cash-movements')Las barras comparan entradas y salidas manuales en una escala común. El neto recibido no representa saldo total de caja ni ingresos por ventas.@break
    @case('cash-sessions')Conteos por estado, sin porcentajes. Una sesión abierta no es una incidencia; una cerrada no acredita conciliación. Esperado, contado y diferencia permanecen no disponibles antes del cierre.@break
    @case('cash-reconciliations')
        @if(($data->totals['closed_cash_sessions']??null)===0)No hay cierres confirmados para evaluar la conciliación.
        @elseif(($data->totals['closing_differences']??null)===null)Diferencia no disponible.
        @else Diferencia firmada acumulada. Los faltantes y sobrantes de distintos cierres pueden compensarse; un neto cero no acredita que todos los cierres cuadren.
        @endif
        Las barras comparan esperado y contado recibidos, sin reconstruir el arqueo.
        @break
    @case('discounts')El promedio corresponde a ventas con descuento. El ticket promedio incluye ventas de total cero. El descuento no representa costo, utilidad ni pérdida; subtotal e ingreso se conservan sin recalcular.@break
    @case('corrections')Registrada no equivale a confirmada. El cobro adicional pertenece a la operación original; no representa una nueva venta ni se deduce de los totales anterior y posterior.@break
@endswitch
</p>
