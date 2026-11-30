# Excepción solicitada: prueba de presentación de Caja

La nueva tabla y el modal cambian deliberadamente el HTML que `CashPresentationTest` compara de forma exacta con las antiguas tarjetas. La ejecución real de Caja y navegación dio 45 pruebas, 107 aserciones y doce fallos en las doce variantes de `closing-panel`; el resto aprobó. Pint aprobó. El código global del comando conjunto fue 0 por ejecutarse Pint después de PHPUnit; no equivale a un PHPUnit aprobado.

La restricción original de modernización prohíbe modificar «Pruebas funcionales existentes» y exige: «Si una mejora visual requiere modificar alguno de estos elementos, detener la intervención correspondiente, documentar el impedimento y solicitar autorización independiente».

Se solicita autorización para modificar únicamente `tests/Feature/CashPresentationTest.php`. [Archivo propuesto completo, aún no aplicado](CashPresentationTest.proposed.php.txt).

El cambio mantiene la comparación estructural exacta para el estado de Caja y los movimientos. Solo para el panel de cierre compara los contratos de formularios, campos, opciones, etiquetas, acciones Livewire, enlaces, estados disabled/required, mensajes y el contenido financiero completo del resumen. Permite únicamente la reorganización visual de tarjetas a tabla y modal y la conversión del botón de resumen en icono con el mismo nombre accesible. Se conservan las comprobaciones explícitas del arqueo ciego y la identidad del script operativo y de las claves de componentes hijos. Pruebas nuevas cubren tabla, importes históricos, modal y navegación directa.

No se modifican fixtures ni pruebas de integración, de servicios o de seguridad. Las autorizaciones anteriores para otras pruebas no se consideran una autorización de este archivo.
