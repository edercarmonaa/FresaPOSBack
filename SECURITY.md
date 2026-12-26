# Seguridad

En Ubuntu usa autenticación SQL con cuentas separadas para desarrollo y pruebas. En Azure usa una cuenta de aplicación con permisos de datos y una identidad distinta para migrar.

Antes de publicar, verifica las actualizaciones de PHP, Laravel, los drivers y las dependencias. Consulta la guía de despliegue para los controles de apertura.

Reportar vulnerabilidades por un canal privado del responsable del repositorio; el contacto privado y responsable de seguridad están **por confirmar**. No publicar pruebas con credenciales, datos de clientes ni vulnerabilidades explotables en issues públicos. Si no existe canal privado, solicitar al propietario que lo habilite antes de compartir detalles.

No guardar secretos en Git. `.env.example` solo incluye marcadores; APP_KEY se genera por entorno y se respalda. Ante exposición, revocar/rotar credenciales y claves afectadas, revisar accesos y evaluar invalidación de sesiones antes de limpiar el historial. Borrar un archivo no revoca una credencial.

Los estilos y las fuentes están en public. Conserva las licencias de terceros. Revisa la política de seguridad de contenido y los encabezados en cada despliegue.

Tailwind CDN introduce dependencia externa y todavía no existe CSP endurecida: ver docs/frontend.md y resolver la estrategia productiva antes del uso real. Las comprobaciones de dependencias no sustituyen revisión del despliegue ni gestión de incidentes.
