# Revisión de seguridad de UI-11

Revisión local del 30/11/2026; no es una prueba de penetración ni una garantía de ausencia de vulnerabilidades.

## Resultados comprobados

- `composer audit --locked --format=json` terminó con código **1**: cinco avisos en tres dependencias ya instaladas. No se modificaron `composer.json` ni `composer.lock`.
- La comparación Git desde el commit inicial de UI-00 no registra cambios en fuentes de aplicación, bootstrap, configuración, rutas ni lógica de módulos. Las vistas, recursos visuales y nuevas pruebas de presentación se distinguen de esas fuentes. [Detalle](modernization-source-scope.json).
- La revisión de `resources/views/`, vistas de módulos y JavaScript visual no encontró `eval`, `new Function`, `innerHTML` ni `insertAdjacentHTML`. El único render sin escape detectado es la navegación compartida, construida por una vista del servidor; su existencia no acredita por sí sola seguridad integral.
- Las preferencias visuales usan una clave propia de almacenamiento y listas explícitas de valores; no se usan para conceder permisos ni almacenar credenciales. Los controles de acceso continúan en el backend existente.
- La sonda pública usa GET sin credenciales, ni envío de formularios. Los accesos web protegidos revisados redirigen a `/login`. Las comprobaciones API conservan el estado observado; una respuesta 404 no se interpreta como prueba de autorización de una ruta existente. La suite completa aporta pruebas funcionales de controles según su resultado final.

## Avisos de dependencias

| Paquete instalado | Aviso | Fuente oficial |
|---|---|---|
| `symfony/http-kernel v7.4.23` | CVE-2026-133743 | [Fragmentos y encabezados reenviados](https://symfony.com/cve-2026-133743) |
| `symfony/mailer v7.4.22` | CVE-2026-133751 | [Omisión de require_tls](https://symfony.com/cve-2026-133751) |
| `symfony/mailer v7.4.22` | CVE-2026-133755 | [Respuestas inyectadas tras STARTTLS](https://symfony.com/cve-2026-133755) |
| `symfony/routing v7.4.23` | CVE-2026-133746 | [Generación de URLs a otro host](https://symfony.com/cve-2026-133746) |
| `symfony/routing v7.4.23` | CVE-2026-133754 | [Parámetros del host](https://symfony.com/cve-2026-133754) |

Las cinco publicaciones oficiales se consultaron y corroboran avisos y versiones afectadas. Indican correcciones en la rama 7.4 a partir de 7.4.24; esto no demuestra que una actualización aislada sea compatible con todo el lock actual. [Inventario exacto del resultado Composer](security-advisories.json).

La aplicabilidad concreta depende de transportes SMTP, generación de URLs, fragmentos y topología de proxy. No se enviaron correos, explotaron rutas, alteraron proxies ni analizaron credenciales. No se afirma explotación efectiva ni se descartan avisos por usar Laravel. Corresponde revisar y actualizar dependencias en un trabajo específico con validación funcional; esta auditoría no autoriza esa modificación.

## Límites

No se ejecutó DAST exhaustivo, fuzzing, pentest, simulación de atacante de red, revisión de infraestructura ni certificación de seguridad. Las credenciales y `.env` no se publican. El control de hashes acredita preservación de archivos durante UI-11; no prueba por sí solo que su configuración previa sea segura para producción.
