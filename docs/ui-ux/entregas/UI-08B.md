# Entrega UI-08B · Cobro y paneles financieros del POS

## 1. Identificación

UI-08B, ejecutada del 27 al 30/11/2026. **Pendiente de aceptación**. UI-08A aceptada al responder «continua» a la propuesta de continuar con cobro y paneles financieros.

## 2. Objetivo

Modernizar los cuatro paneles financieros existentes del POS manteniendo operaciones, permisos, importes, reintentos y textos de seguridad.

## 3. Alcance autorizado

Cobro, operaciones con motivo, descuentos y correcciones en `/pos`. Solo clases raíz en cuatro vistas, enlace CSS en la página, una hoja nueva, pruebas nuevas, documentación y evidencias. Sin cambios de dominio, API, persistencia, autorización, idempotencia o transacciones. No se modifican plantillas de impresión, PDF o XLSX.

## 4. Estado inicial

Repositorio limpio después de nuevos merges del usuario. UI-08A presente y sus 167 entradas del manifiesto coinciden al iniciar. Línea base: 396 pruebas / 1.900 aserciones, 47,125 s, 98 MB. Pint, Larastan, Composer strict y requisitos de plataforma pasan. No se ejecutó integración SQL como línea base previa a editar. El índice vivo contenía de nuevo marcadores de merge comprometidos previamente.

## 5. Estado inicial y final de Git

HEAD permanece `24da68a0e434a12f872d6d161e1983b71f25e649`, en main. Inventario inicial de 4607 archivos. Índice sin cambios, sin staging. No se hacen commits, pushes, ramas ni despliegues. Los merges observados al iniciar son ajenos a esta entrega. [Integridad](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-08b/source-integrity.json).

## 6. Archivos creados

`public/css/ui/pos-finance.css`; `tests/Feature/PosFinancePresentationTest.php`; `tests/Integration/PosFinancePresentationHttpTest.php`; cinco vistas originales, FixtureData y README bajo `tests/Fixtures/UI08B/`; [guía](../finanzas-pos-ui08b.md), este informe, QA y evidencias. [Inventario sellado](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-08b/manifest.json).

## 7. Archivos modificados

`Modules/Sales/resources/views/livewire/checkout-panel.blade.php`, `sale-actions-panel.blade.php`, `discount-panel.blade.php` y `correction-panel.blade.php`: únicamente la clase raíz. `Modules/Sales/resources/views/pos.blade.php`: carga de CSS. `docs/ui-ux/ESTADO.md`: reconciliación y aceptaciones. Los archivos CSS de UI-08A y el componente padre point-of-sale permanecen intactos.

## 8. Justificación de cambios

Se reutilizan tokens, Inter local, foco visible y controles de 44 px. Los alias temáticos se calculan en la página por encima del ámbito heredado claro, sin duplicar paletas. Las cifras largas ajustan su distribución sin truncarse ni recalcularse. Las confirmaciones se distinguen visualmente mediante el submit existente. Los estados deshabilitados siguen siendo los atributos y guardas originales; no se agregan bloqueos, confirmaciones ni acciones.

## 9. Evidencias visuales

165 PNG; matriz de 72 combinaciones más estados adicionales, historial abierto, fuente al doble y comparación anterior/actual. [Antes](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/evidencias/ui-08b/before-checkout-1366.png), [después](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/evidencias/ui-08b/after-checkout-1366.png), [cobro oscuro móvil](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/evidencias/ui-08b/chrome-checkout-panel-dark-390.png), [corrección a 320](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/evidencias/ui-08b/chrome-correction-panel-dark-320.png). Son paneles aislados con datos ficticios; no capturas de operaciones reales. Se conserva una captura intermedia del hallazgo de contraste.

## 10. Resultados de pruebas

Comandos desde PowerShell en la raíz, precedidos por `.\scripts\local.cmd`.

| Comando | Línea base | Final |
|---|---|---|
| `php vendor/phpunit/phpunit/phpunit --testsuite Feature,Architecture` | 396 / 1.900 | 445 / 2001 |
| `php vendor/phpunit/phpunit/phpunit tests/Feature/PosFinancePresentationTest.php` | No existía | 49 / 101 |
| `php -d memory_limit=1536M vendor/phpunit/phpunit/phpunit` con los once archivos SQL siguientes | No ejecutada | 87 / 1021 |
| `composer lint` | Pasa | Pasa |
| `composer analyse` | Pasa | Pasa, sin errores |
| `composer validate --strict` | Pasa | Pasa |
| `composer check-platform-reqs` | Pasa | Pasa |

Archivos SQL bajo `tests/Integration/`: PointOfSaleTest, PosIdempotencyTest, CheckoutLivewireTest, CheckoutIntegrityTest, CheckoutHttpTest, SaleReasonsWebTest, SaleDiscountsWebTest, SaleCorrectionsWebTest, SaleCorrectionsTest, SaleReceiptsWebTest y PosFinancePresentationHttpTest. Resultado sin errores, fallos u omisiones. Feature/Architecture final: 47,565 s y 102 MB. SQL: 451,757 s y 92 MB. [Logs y JUnit](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-08b/README.md). La comparación de 48 escenarios conserva atributos, textos, importes, formularios, límites y escape. La prueba de fuente completa permite exclusivamente las clases raíz y la hoja CSS. La regresión real cubre inmovilidad histórica, reintentos, pagos adicionales, reembolso bloqueado, auditoría, rollback y eventos secundarios, sin modificar pruebas existentes.

## 11. Accesibilidad

113 comprobaciones explícitas en navegador. Labels nativos y avisos conservados; historial accesible por Enter y foco visible. Objetivos visibles de al menos 44 px en la matriz. 20 pares medidos: mínimo textual 5.86:1 y borde 3.29:1, incluido texto histórico de folio/sesión. Fuente raíz al 200 %, tema automático, movimiento reducido y almacenamiento bloqueado verificados. No constituye certificación WCAG ni prueba de lector de pantalla.

## 12. Responsive

Chrome: 2560×1440, 1920×1080, 1366×768, 1024×768, 768×1024, 390×844 y 320×844. Edge: 1366×768 y 390×844. Cuatro paneles en ambos temas: 72 combinaciones sin desbordamiento global ni controles pequeños detectados. Los otros 44 estados se revisan en ambos temas a 390 px. Montos largos y fuente al doble también se comprueban a 320. Se usa ancho de panel de 370/330 px en escritorio para representar su columna; la composición real se monta en integración HTTP. [Matriz](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-08b/responsive.csv).

## 13. Rendimiento frontend

Chrome 1366×768, diez muestras calientes por fase con orden alternado y sin suite SQL concurrente. LCP antes mín./mediana/máx.: 96/118.0/144 ms; después: 128/134.0/144 ms. CLS máximo: 0. [Muestras](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/evidencias/ui-08b/performance-isolated.json), [resumen](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-08b/performance-summary.json). La muestra local no representa usuarios autenticados ni demuestra mejora causal. Una hoja CSS adicional; sin JavaScript nuevo de producto ni dependencias de hosting.

## 14. Integridad

Solo seis diferencias en 4607 archivos iniciales. Se conservan 212 archivos existentes de pruebas y los diez protegidos, incluidos .env, .env.testing, conexión y locks, comparados con hashes iniciales de esta subetapa. Los manifiestos previos conservan sus entradas con las excepciones ya presentes; UI-08A solo tiene el cambio autorizado de su vista activa pos.blade.php para cargar la nueva hoja. Sus copias y evidencias permanecen iguales. `fresapos_test` terminó sin tablas; /up y /login responden 200 y /pos anónima 302 a login. No se calcularon hashes de filas operativas.

## 15. Hallazgos preexistentes

Los merges del usuario reintrodujeron marcadores y estados antiguos en ESTADO.md. Se actualizó únicamente el índice vivo. Las diferencias históricas registradas de tokens, tema, layout, prueba excepcional y vistas activas de Reportes no son cambios de UI-08B. Las cuatro vistas financieras tenían estilos claros que no seguían el tema oscuro.

## 16. Incidencias y correcciones

La revisión automática de permisos rechazó una llamada el 27/11 por límite de uso; la validación final de esa llamada no se ejecutó y no se eludió el control. La tarea se retomó el 30/11. Una sonda usaba isDisabled sobre fieldset; se corrigió para comprobar su propiedad nativa y los controles hijos. La inspección manual encontró contraste insuficiente en pos-id oscuro: se corrigió el token, se amplió la medición y se repitió la matriz. Se corrigieron caracteres de documentación afectados por codificación. [Registro](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-08b/incidents.json). Se conserva el resultado visual anterior a la corrección histórica y su captura; no cada log intermedio.

## 17. Riesgos

Las referencias aisladas no ejecutan hidratación Livewire ni cambios reactivos de método de pago. Estos comportamientos se cubren por integración real seleccionada, sin equivaler a un recorrido autenticado de navegador. Los alias dependen del contexto de página del POS: trasladar los paneles a otra página requiere proporcionar ese contexto.

## 18. Limitaciones

Chrome y Edge headless, ambos Chromium. Datos ficticios, sin cifras del negocio. Los controles wire:model aparecen sin sus valores hidratados en las fixtures estáticas; las ramas y resúmenes se renderizan con los datos de cada caso. Node/Playwright solo son herramientas de QA ya disponibles. No se alteran impresión térmica, PDF, XLSX o mecanismos offline.

## 19. Verificaciones no ejecutadas

Suite global completa, concurrencia/estrés, navegador autenticado extremo a extremo, lector de pantalla, auditoría WCAG integral, axe/Lighthouse/INP, Firefox/Safari, dispositivos táctiles y zoom nativo: pendientes fuera de esta subetapa. Fuente raíz al doble sí comprobada. Azure SQL y cPanel no evaluados. No se preparan datos en fresapos ni se inspeccionan sus filas para hashes.

## 20. Criterios de aceptación

Temas, controles, foco, responsive y contraste seleccionado verificados. Atributos, guardas, textos, límites e importes preservados. Regresión financiera seleccionada satisfactoria. PHPUnit, Pint, Larastan, Composer y plataforma pasan. Sin cambios a reglas de negocio, API, datos operativos o pruebas existentes. Los requisitos fuera de la cobertura descrita siguen pendientes; la aceptación definitiva pertenece al responsable.

## 21. Recomendaciones

Revisar los paneles con una cuenta autorizada y completar el recorrido con lector de pantalla. Próxima propuesta: UI-09, revisión integral responsive y de accesibilidad de los módulos existentes, conforme al encargo original. No iniciar sin autorización.

## 22. Propuesta de estado final

**Pendiente de aceptación**, con las limitaciones documentadas. UI-08B finaliza aquí y no inicia UI-09 automáticamente.
