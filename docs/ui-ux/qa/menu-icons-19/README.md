# Iconos representativos de navegación

Validado el 08/12/2026.

Se sustituyeron los símbolos genéricos por SVG locales del componente compartido. El menú principal muestra recibo (Ventas), caja registradora (Caja), paquete (Catálogo), controles (Administración) y gráfica (Reportes). Los submenús usan paquete para Productos, cuadrícula para Categorías, usuarios para Administración de usuarios, perfil para Mi cuenta, portapapeles con verificación para Motivos autorizados y gráfica circular para Resumen. Los submenús de Reportes Ventas y Caja comparten los símbolos de sus funciones.

Los iconos mantienen `aria-hidden="true"`, `focusable="false"`, tamaño de 20 px y color heredado para ambos temas. Las etiquetas permanecen visibles. Se ajustó la alineación para mantener el texto junto al icono en móvil. No se añadieron dependencias ni se modificaron destinos, permisos, rutas, pruebas existentes, configuración ni datos.

Validaciones ejecutadas con PowerShell:

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/LayoutNavigationTest.php tests/Feature/ReportGroupsTest.php tests/Feature/DesignSystemRenderingTest.php
.\scripts\local.cmd php vendor/bin/pint --test
.\scripts\local.cmd php vendor/bin/phpstan analyse --memory-limit=1G --no-progress
git diff --check
```

- Línea base y resultado final: 32 pruebas y 257 aserciones, aprobadas en ambas ejecuciones.
- Pint y Larastan: salida 0, sin errores.
- Navegador Chrome: 40 comprobaciones aprobadas, sin errores JavaScript; 1366 y 390 px, claro y oscuro. [Capturas y resultados](browser/summary.json) con vistas Blade y datos ficticios, sin sesión operativa ni SQL.
- App local `/up`: HTTP 200. No se ejecutaron pruebas SQL ni la suite completa porque el cambio es de iconos y alineación.

Una sustitución automática inicial alteró texto de cuatro vistas. Se corrigieron exclusivamente las líneas afectadas y se comprobó que el diff final contiene solo iconos, su prop opcional y alineación. La revisión automática rechazó una propuesta de restauración completa desde Git por riesgo de sobrescribir cambios locales; esa restauración no se ejecutó. La corrección puntual conservó la navegación de Reportes, todos sus submenús y los permisos originales.

No se hicieron commits ni pushes. No quedan bloqueos ni autorizaciones pendientes para este ajuste.
