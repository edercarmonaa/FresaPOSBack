# Excepción autorizada para la presentación de cierres

Solicitud y autorización: 30/11/2026. Registro de cierre: 01/12/2026.

Se solicitó ajustar únicamente `tests/Feature/CashPresentationTest.php` según la [propuesta](test-proposal.md), porque su comparación estructural exacta exigía las antiguas tarjetas en las doce variantes del panel de cierre. El responsable respondió: **«Sí, autorizar ese ajuste»**.

La excepción se aplicó solo a la comparación de `closing-panel`, agregando un contrato de controles, acciones, mensajes y contenido financiero del resumen. Las comparaciones estructurales del estado de caja y de movimientos, las comprobaciones explícitas del arqueo ciego y la identidad de scripts operativos y claves de componentes hijos se conservaron. No se modificaron fixtures históricos ni pruebas de integración.

El archivo propuesto conserva el estado del momento en que se pidió permiso. La versión aplicada incluye el formato de Pint. Las pruebas nuevas de tabla, modal, acceso directo y eventos están en `tests/Feature/CashHistoryPresentationTest.php`.
