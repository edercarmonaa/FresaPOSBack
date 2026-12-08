# Reportes sin la sección Criterios del reporte

Estado: autorizado y aplicado. El usuario confirmó «Sí, autorizar esos dos ajustes». Se retiró la sección de la vista compartida y únicamente del HTML histórico esperado de las dos pruebas delimitadas.

La instrucción original protege las «Pruebas funcionales existentes» y exige «solicitar autorización independiente». Se solicita adaptar únicamente `tests/Feature/ReportPresentationTest.php` y `tests/Feature/ReportAdministrationPresentationTest.php` para retirar de su HTML esperado la sección cuyo encabezado es exactamente Criterios del reporte. Se utilizará un helper nuevo que transforma solo la expectativa histórica; no se normalizará la vista actual ni se editarán fixtures.

Los controles, filtros, tablas, importes, permisos, scripts, límites de exportación, enlaces y paginación seguirán comparándose íntegramente. Las notas internas, la API y las exportaciones no se modifican: el encargo corresponde a la sección visible de las pantallas de reportes.

Línea base real: 40 pruebas y 392 aserciones, aprobadas antes de retirar la sección. Comando PowerShell: `.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/ReportPresentationTest.php tests/Feature/ReportAdministrationPresentationTest.php`.
