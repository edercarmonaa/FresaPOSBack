# Corrección del resumen de cierre fuera de pantalla

Fecha: 01/12/2026. Corregido y validado.

## Reproducción y causa

La captura del usuario muestra un diálogo abierto dentro del flujo de la página, sin el fondo modal y con su parte inferior fuera de la ventana. Se reprodujo ese mismo comportamiento reemplazando un diálogo nativo abierto por una copia de su DOM: la copia conserva `open`, pero pierde el estado nativo `:modal`.

El código anterior omitía la apertura si encontraba `dialog.open`. En Chrome de escritorio la reproducción dejó el cuadro en `y=393.5`, con su borde inferior en `1085.5` para una ventana de 724 píxeles de alto y `position:absolute`. Reemplazar también el componente padre podía ocultar la pestaña de cierre y copiar una barra de pestañas sin sus manejadores.

## Cambios

- `public/js/ui/cash-history.js`: distingue `open` de `:modal` y restablece la apertura nativa de los diálogos reemplazados. Espera el siguiente frame para permitir que se reconstruyan las pestañas, activa la del cierre y conserva el bloqueo del fondo. Los eventos de cierre antiguos no retiran el bloqueo ni desplazan el foco si el diálogo ya se reabrió.
- `public/js/ui/cash-tabs.js`: elimina una barra visual copiada sin manejadores al inicializar un componente padre reemplazado, antes de crear su barra operativa.
- `public/css/ui/cash.css`: fija explícitamente el resumen respecto de la ventana, con `position:fixed` e `inset:0`. Conserva los márgenes, tamaño máximo y desplazamiento interno del recibo, con encabezado y botón Cerrar visibles.

No se modificaron componentes PHP, servicios financieros, formularios, permisos, migraciones, configuración, dependencias ni pruebas existentes. No se generaron cierres ni movimientos reales, ni se hicieron commits o pushes. No se requiere una excepción para pruebas protegidas.

## Validación real

| Comprobación | Resultado |
|---|---|
| PHPUnit, línea base: `tests/Feature tests/Architecture` | 506 pruebas, 2945 aserciones; aprobadas |
| PHPUnit, final: `tests/Feature tests/Architecture` | 506 pruebas, 2945 aserciones; aprobadas |
| Pint `--test`, antes y después | Aprobado |
| Larastan `analyse --no-progress`, antes y después | Sin errores |
| Reproducción inicial de navegador | 70 comprobaciones, 30 fallos; cero errores JavaScript |
| Regresión final de navegador | 80 comprobaciones aprobadas; cero fallos y cero errores JavaScript |

Los comandos PHP se ejecutaron con `scripts\local.cmd` desde PowerShell. Los navegadores fueron Chrome 158.0.8127.37 y Edge 158.0.4370.45, con temas claro y oscuro; anchos 1366, 390 y 320 en Chrome y 1366 y 390 en Edge, con altura de 724 píxeles. Se inspeccionaron las capturas de escritorio claro y móvil oscuro.

La regresión comprueba apertura tras el evento de cierre, sustitución del diálogo abierto, posición y pie dentro de pantalla, sustitución del componente padre, activación de la pestaña correcta, ausencia de barras duplicadas, botón Cerrar, reapertura desde historial y Escape con liberación del bloqueo de desplazamiento.

La prueba usa fixtures Blade actuales con datos ficticios, sin sesión real, SQL ni hidratación Livewire. Reproduce el reemplazo DOM y comprueba el estado modal nativo real; no afirma haber generado un cierre desde la sesión del usuario. No se repitieron pruebas SQL porque esta corrección solo modifica CSS y JavaScript y no ejecuta operaciones financieras.

HTTP 200 en `/up`, `/js/ui/cash-history.js`, `/js/ui/cash-tabs.js` y `/css/ui/cash.css` de la aplicación local. Para cargar los recursos actualizados en una pestaña existente, recargar con Ctrl+F5.

Evidencias: [antes](browser/before/summary.json), [después](browser/after/summary.json), [escritorio](browser/after/chrome-light-1366.png), [móvil](browser/after/chrome-dark-390.png).

## Repetición local del caso visual

Desde la raíz, en PowerShell, con Playwright y el runtime privado de QA ya disponibles:

```powershell
New-Item -ItemType Directory -Force .tools/cash-summary-fixtures | Out-Null
.\scripts\local.cmd php docs/ui-ux/qa/cash-summary-modal-10/export-fixtures.php
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/cash-summary-modal-10/verify-dialog.cjs after
```

Los archivos `browser/before` conservan el resultado anterior a la corrección; el código actual debe pasar la ejecución `after`.
