# Aceptación de UI-11 con observaciones

Fecha: 30/11/2026.

Se registra la respuesta «continua» del responsable a la solicitud de aceptar el cierre con observaciones. Con ella queda aceptada la modernización hasta UI-11. No constituye autorización para modificar dependencias protegidas, iniciar otra etapa o desplegar.

El [informe final](../../14-informe-final.md), la [entrega UI-11](../../entregas/UI-11.md) y las evidencias selladas conservan su contenido y su estado histórico de propuesta de aceptación. El estado vigente se consulta en el [índice vivo](../../ESTADO.md).

## Resultados ya ejecutados

- PHPUnit completo: 1097 pruebas y 13184 aserciones, sin errores, fallos ni omisiones.
- Pint y Larastan: código de salida 0.
- Auditoría visual: 1026 observaciones, 84 comprobaciones de teclado y 26 de reflow aprobadas.
- Navegador: 36 comprobaciones públicas y 22 de Auth autenticado aislado aprobadas.
- Composer audit: código 1 por cinco avisos preexistentes en tres paquetes Symfony.

Son resultados de la entrega UI-11, no ejecuciones nuevas durante este registro documental. Se conserva el [detalle verificable](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-11/delivery-check.json).

## Observaciones conservadas

Siguen pendientes la corrección controlada de los cinco avisos de dependencias, Lighthouse, INP de usuarios reales, lectores de pantalla, dispositivos físicos, Firefox/Safari, flujos financieros completos autenticados en navegador, operación offline integral y compatibilidad productiva de Azure SQL/cPanel. El informe final detalla el alcance y las limitaciones. La aceptación no equivale a una certificación de producción.

## Integridad del registro

El índice recibido contenía otra vez marcadores de merge y estados anteriores al cierre. Se conserva una [copia exacta](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/aceptaciones/ui-11/estado-recibido.md.txt) antes de reconstruir únicamente el índice vivo con los estados ya acreditados y esta aceptación. Las entregas y evidencias históricas permanecen intactas.

HEAD recibido: `f21617d37359007cdbc17dbf2ae5f37642d55a96`.

SHA-256 del índice recibido: `76fb226805d8d078cd9d208a91e5619a03ef696ed58a7128492b30c365efb7a3`.

Cambios de esta actuación: índice vivo y este registro con su copia de entrada. Sin cambios de aplicación, pruebas, base de datos o dependencias; sin commits ni pushes. No se repite la suite para estos cambios exclusivamente documentales.
