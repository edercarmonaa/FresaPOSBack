# UI-10: propuesta de CSS local

Fecha: 30/11/2026. Estado: propuesta; la aplicación y las pruebas existentes todavía no se han modificado en UI-10.

La línea base ejecutada registra 445 pruebas, 2.493 aserciones y cero fallos. Pint, Larastan, la validación de Composer y los requisitos de plataforma finalizaron con código 0.

El layout compartido carga `@tailwindcss/browser@4.1.18` desde jsDelivr y compila estilos en el navegador. En una carga observada, este recurso transfirió 54.066 bytes y su cuerpo JavaScript descomprimido ocupó 262.709 bytes. Es una observación local, sin atribuirle todavía una mejora de LCP.

Se preparó un prototipo aislado con el mismo compilador ya utilizado por el proyecto, conservando su cabecera MIT. El CSS resultante ocupa 11.094 bytes. La entrada incluye 444 archivos PHP/JavaScript de las vistas, módulos y JavaScript visual, además de los 119 estados HTML de QA. La extracción amplia contiene 13.768 candidatos; el compilador conserva las utilidades válidas. No se instaló ningún paquete ni se agregó un requisito de Node al servidor.

La comparación preliminar de Mi cuenta, Acceso e Inicio no detectó diferencias en la geometría y las propiedades visuales seleccionadas de sus 196, 121 y 58 elementos, respectivamente. Falta completar la matriz de pantallas, temas, tamaños y rendimiento. Esto no equivale a certificar toda la interfaz.

## Crear

- CSS local generado, con procedencia y mecanismo de regeneración documentados.
- Instrumentos y evidencias de comparación visual y rendimiento de UI-10.
- Informe de la etapa y comprobaciones adicionales independientes, si son necesarias.

## Modificar

- `resources/views/layouts/app.blade.php`: sustituir únicamente el script del compilador por la hoja local, conservando los recursos de Livewire, la fuente y el resto del layout.
- `docs/ui-ux/ESTADO.md`: registrar la aceptación de UI-09 y el estado real de UI-10.
- **Solo con autorización expresa:** en `tests/Feature/BootstrapTest.php`, sustituir la expectativa del CDN por la comprobación del CSS local y la ausencia del compilador. Conservar las comprobaciones de Livewire, módulos y `/up`.

## No tocar

Reglas de negocio, importes, SQL, conexiones, autenticación, permisos, servicios, modelos, migraciones, API, sincronización, almacenamiento offline, caché del servidor, dependencias Composer, otras pruebas existentes y evidencias históricas. Tampoco se realizarán commits ni pushes.

## Motivo de la autorización

El encargo original prohíbe modificar pruebas existentes. `BootstrapTest.php` exige actualmente la URL exacta del compilador CDN; esa condición debe actualizarse de manera explícita si se adopta el CSS local. No se conservará una URL ficticia en el HTML para satisfacer esa expectativa.

La implementación definitiva queda supeditada a esa excepción y a que la comparación completa no detecte regresiones. Si el prototipo falla, se conserva la solución actual y se documenta el resultado.
