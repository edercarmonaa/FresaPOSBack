# Caja: pestañas de movimientos y arqueo

Fecha: 30/11/2026. Solicitud: mostrar Movimientos de efectivo y Arqueo y cierre de caja dentro de pestañas.

El resumen de caja, fondo inicial, apertura y actualización de estado permanecen arriba. Debajo se muestra una pestaña por cada panel que ya renderizaba el servidor. Movimientos queda seleccionado al entrar; durante el arqueo ciego, al retirarse el componente de movimientos, queda seleccionado Arqueo y cierre. No se crean pestañas para paneles ausentes por permisos o disponibilidad.

Las pestañas se agregan como mejora visual mediante `public/js/ui/cash-tabs.js`, cargado únicamente desde `Modules/Cash/resources/views/desk.blade.php`. Sus estilos están en `public/css/ui/cash.css`. El script conserva los componentes en su posición original y alterna su visibilidad sin desmontarlos, enviar solicitudes ni restablecer campos. Sigue los cambios de DOM para recuperar la selección y las relaciones ARIA cuando se actualizan los paneles. Sin JavaScript se conserva la presentación original de los paneles disponibles.

Se usan `tablist`, `tab`, `tabpanel`, `aria-selected`, `aria-controls`, `aria-labelledby` y foco itinerante. Las flechas izquierda/derecha, Inicio y Fin seleccionan pestaña y desplazan el foco. Tab permite entrar en el panel seleccionado. En móvil los botones se apilan sin desbordamiento.

## Resultados ejecutados

- `scripts/local.cmd php vendor/phpunit/phpunit/phpunit --testsuite Feature,Architecture`: **448 pruebas y 2606 aserciones**, sin fallos. Incluye las 30 variantes de Caja y la comprobación de identidad del script operativo y de las claves de componentes hijos.
- Pint y Larastan: código 0, sin errores.
- [Navegador](browser-results.json): **48 estados y ocho transiciones simuladas**, aprobados, sin errores JavaScript. Chrome y Edge; 320 y 1366 px; claro/oscuro; caja abierta, arqueo ciego, cierre pendiente, solo lectura, cerrada y sin aprovisionar.
- Se comprobó selección única, enlaces ARIA, teclado, conservación de importe y concepto al cambiar de pestaña, reconstrucción del tablist tras su retirada y reemplazo de un panel, y adaptación cuando desaparece/reaparece el panel de movimientos. No hubo desbordamiento horizontal.
- Se revisaron capturas de escritorio y móvil. Ocho PNG muestran ambos paneles en las dos anchuras y temas, con datos ficticios.

No se modificaron vistas internas de los componentes, sus scripts operativos, bindings, formularios, claves, condiciones de permisos o protección del conteo ciego, ni pruebas existentes. El servidor sigue retirando los movimientos y el fondo inicial durante el arqueo; no se sustituye esa protección por ocultación CSS. No se modificaron datos operativos, servicios, rutas o dependencias.

Los fixtures renderizan Blade real con identidad y permisos en memoria, conexiones SQL deshabilitadas y valores ficticios. Las sustituciones de DOM simulan actualizaciones; no constituyen una prueba nueva de Livewire autenticado con operaciones financieras. La suite SQL completa y el cierre real en navegador no se repitieron para este cambio visual.

## Reproducción

Desde PowerShell en la raíz, reutilizando Playwright y navegadores ya instalados:

```powershell
.\scripts\local.cmd php docs/ui-ux/qa/cash-tabs-04/export.php
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/cash-tabs-04/browser.cjs
```

El exportador genera doce fixtures privadas en `.tools/cash-tabs-fixtures`. El navegador intercepta solicitudes GET para servir solo fixtures y recursos públicos locales; no contacta con la aplicación operativa ni envía formularios. Una nueva ejecución reemplaza únicamente las evidencias de esta iteración. Para revisar la pantalla operativa, abrir Caja con una cuenta autorizada y recargar con Ctrl+F5.
