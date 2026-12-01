# Ajuste puntual del resumen esperado en la prueba histórica

Estado: autorizado mediante «Sí, autorizar ese ajuste» y aplicado únicamente al archivo indicado. Véase [authorization.md](authorization.md).

Archivo único: `tests/Feature/CashPresentationTest.php`.

La modernización original protege las «Pruebas funcionales existentes» y exige «solicitar autorización independiente» para modificarlas.

Se propone adaptar únicamente el resumen esperado de sus cuatro estados con recibo: mostrar el formato `Y-m-d H:i:s` también en Cierre, usar la etiqueta Cierre y esperar Usuario no disponible en los campos de usuario de sus fixtures históricas, que no aportan identificadores de usuario válidos ni un mapa de nombres.

Las nuevas pruebas independientes cubrirán nombres distintos y escapados, identidad no disponible, fechas y conservación del recibo original. No se modifican fixtures, importes, cálculos, permisos, controles, estados ni la protección del arqueo ciego. Se conservan todas las comparaciones existentes, incluida la identidad del script operativo y las claves Livewire.
