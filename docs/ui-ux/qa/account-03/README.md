# Mi cuenta dentro de Administración

Fecha: 30/11/2026. Cambio solicitado: ubicar «Mi cuenta» dentro de Administración. Se retira de Ventas y Catálogo y se muestra una sola vez dentro de Administración. El grupo se conserva en POS cuando la cuenta ya era visible allí. Las condiciones de acceso existentes permanecen iguales; se marca la página actual al visitar Mi cuenta. No se cambian rutas ni permisos.

Archivos: parciales de navegación de Sales y Catalog, `resources/views/layouts/partials/navigation.blade.php` y nuevo parcial `administration-navigation.blade.php`. Se agrega `tests/Feature/AccountNavigationPlacementTest.php`, sin modificar pruebas existentes.

## Resultados reales

- Pruebas nuevas de ubicación y existentes de cabecera, Design System y bootstrap: **12 pruebas, 160 aserciones, aprobadas**. La nueva prueba recorre doce perfiles de permisos y cuatro contextos, comprobando ubicación, unicidad y visibilidad.
- Ejecución conjunta con `LayoutNavigationTest`: **16 pruebas, 153 aserciones, un fallo**. El caso administrador exige dos enlaces idénticos de Mi cuenta heredados de Ventas y Catálogo. La nueva interfaz tiene uno. El resto de los destinos coincide.
- Pint: código 0.
- Tras la autorización y el ajuste: `scripts/local.cmd php vendor/phpunit/phpunit/phpunit --testsuite Feature,Architecture`: **448 pruebas, 2606 aserciones, sin fallos**. Pint y Larastan finales: código 0.
- Navegador: **36 estados aprobados** en Chrome y Edge, tres anchos, dos temas y tres contextos. Un único enlace de Mi cuenta dentro de Administración y sin desbordamientos ni errores JavaScript. [Resultado](browser-results.json). Las capturas de esta iteración muestran Administración abierto.
- El primer comando conjunto termina ejecutando Pint después de PHPUnit; su código global 0 no significa que PHPUnit haya aprobado. El fallo anterior se conserva explícitamente.

## Excepción autorizada

La instrucción original de modernización prohíbe modificar «Pruebas funcionales existentes» y dice: «Si una mejora visual requiere modificar alguno de estos elementos, detener la intervención correspondiente, documentar el impedimento y solicitar autorización independiente».

El responsable autorizó el ajuste mediante «Sí, autorizar ese ajuste». Se modificó únicamente la comparación de destinos de `tests/Feature/LayoutNavigationTest.php`, eliminando de la expectativa histórica solo la repetición de `[route('auth.account'), 'Mi cuenta']`. Los demás destinos, duplicados, perfiles y comprobaciones permanecen intactos. El nuevo test exige exactamente un enlace de cuenta dentro de Administración cuando corresponde y ninguno cuando no corresponde. [Cambio exacto aplicado](legacy-test-proposal.patch), [autorización](authorization.md).

La interfaz queda implementada y la excepción aplicada, con regresión web y de arquitectura aprobada. El fallo histórico anterior queda documentado y no se elimina del registro. La suite SQL completa no se repite para esta reubicación de enlaces; no se modifican datos operativos ni servicios.

Para reproducir las pruebas de ubicación y el fallo histórico desde PowerShell:

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/AccountNavigationPlacementTest.php tests/Feature/LayoutNavigationTest.php
```

Para la revisión visual con permisos ficticios en memoria, sin datos operativos:

```powershell
.\scripts\local.cmd php docs/ui-ux/qa/navbar-01/export.php
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/account-03/browser.cjs
```
