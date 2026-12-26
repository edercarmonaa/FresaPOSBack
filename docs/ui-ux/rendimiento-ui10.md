# Rendimiento frontend: UI-10

El layout compartido sirve [Tailwind 4.1.18 ya generado](../../public/css/ui/tailwind.css), antes de los tokens y componentes propios. Se elimina el script `@tailwindcss/browser` de la página operativa y se conservan los recursos locales de Livewire y los scripts de navegación, preferencias y POS. El servidor PHP no ejecuta una compilación.

La hoja ocupa 11.094 bytes. El recurso JavaScript anterior tenía 262.709 bytes descomprimidos en la observación inicial. Estas cifras describen recursos distintos: no son una reducción del CSS existente ni una medida del total transferido por la página. El benchmark registra por separado la transferencia real y los tiempos de cada recurso.

## Procedencia y mantenimiento

La generación usa el mismo compilador 4.1.18 y conserva su cabecera y [licencia MIT oficial](https://raw.githubusercontent.com/tailwindlabs/tailwindcss/v4.1.18/LICENSE). No hay actualización de dependencias. [Procedencia](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-10/css-provenance.json) registra hashes del compilador, CSS y entradas. Se extraen conservadoramente candidatos de PHP de módulos/vistas, JavaScript visual y las 119 referencias de QA. El compilador decide cuáles son utilidades válidas. La entrada amplia evita depender solo de una pantalla o de la rama de un formulario.

Las clases de utilidad deben aparecer completas en las fuentes; no formar nombres nuevos concatenando fragmentos. Si se agregan utilidades o ramas visuales, regenerar con [la herramienta de mantenimiento](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-10/generate-css.cjs), comprobar su salida y repetir los estados afectados. Las clases propias `ui-*` y `pos-*` siguen en sus hojas actuales. No se crean carpetas ni herramientas de compilación en producción. Las instrucciones de QA usan las herramientas locales ya disponibles.

## Recursos conservados

Inter continúa local, con precarga y `font-display: swap`; su archivo variable ocupa 352.240 bytes. Se conserva completo para evitar perder glifos o pesos. No se instala un conversor de fuentes ni se cambia el aspecto tipográfico. Los iconos SVG, imágenes de catálogo, CSS de cada módulo y JavaScript visual permanecen intactos. Tampoco se agrupan recursos que se cargan solo en pantallas específicas.

## Alcance de las conclusiones

Los resultados son de laboratorio sobre referencias estáticas con datos ficticios, complementadas por pruebas HTTP reales contra SQL Server independiente. Las cifras no incluyen consultas reales, sesiones de usuarios, red móvil física ni el rendimiento de Azure/cPanel. Las condiciones y muestras están en [QA](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-10/README.md); las conclusiones cuantitativas y pendientes se registran en el [informe UI-10](entregas/UI-10.md).

La comprobación con URLs externas bloqueadas acredita la carga de los recursos visuales locales. El funcionamiento integral offline conserva su implementación anterior; no se afirma haberlo vuelto a validar por completo. INP de campo y puntuaciones Lighthouse quedan diferenciados de las mediciones propias.
