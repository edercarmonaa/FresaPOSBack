# Decisiones visuales

Se reutilizan layout, tokens, fuente local, controles, iconos y temas de FresaPOS. El recurso nuevo `account-center.css` se limita a `.ui-account-center` y `.ui-account-password`; `auth.css`, login, administración global y el JavaScript compartido permanecen intactos. No hay nuevas dependencias.

La navegación usa enlaces nativos a cuatro secciones presentes en la página. No simula pestañas ARIA, no cambia rutas, no hace consultas y no almacena selección. Esta opción evita ocultar mensajes de Livewire o validación. La identidad es compacta, con inicial decorativa, nombre, usuario y roles recibidos; el acceso administrativo conserva su permiso.

Seguridad y Terminal se presentan en dos columnas cuando hay espacio. Los formularios conservan su independencia dentro de `details/summary` nativos. Al existir errores se abren todos los formularios, porque `current_password` y `pin` se comparten entre operaciones y el backend no identifica el formulario de origen. No se adivina el origen ni se ocultan errores. Las respuestas y textos originales de éxito/error siguen siendo la autoridad.

No se añade mostrar/ocultar contraseña, medidor de fortaleza, estado de PIN, terminal o sesión actual, selector de empleados ni un nuevo paso obligatorio de confirmación. Tampoco se añade JavaScript para manipular credenciales o navegación. La contraseña permanece oculta por defecto, con sus atributos de gestores de contraseñas y sin repoblación sensible.

La consulta de sesiones combina ULID y Consultar en una barra compacta. Se conservan seis columnas, filas, permisos, ordenamiento y acciones. El historial mantiene hasta 50 registros y usa desplazamiento localizado con encabezados fijos; no se incorpora paginación ni filtros nuevos. Revocar tiene ancho suficiente; revocaciones masivas se separan visualmente y explican su alcance verificado.

La fecha se divide visualmente en fecha y hora UTC, conservando todos los decimales originales de los segundos. `time[datetime]` conserva la cadena original completa, también incluida como texto accesible. No se parsea a hora local ni se usa el reloj del navegador para decidir vigencia. El parcial de fecha no consulta ni calcula estados.

La corrección del encabezado usa z-index limitado a estas dos vistas, después de observar el problema en la referencia. La primera revisión detectó desbordamiento móvil porque el texto accesible absoluto de las fechas carecía de un ancestro de posición; `position:relative` en `time` corrigió la causa, sin ocultar contenido ni eliminar datos.

El cierre de sesión ocupa una acción de ancho adecuado en su panel final. Formularios sensibles se diferencian por texto, agrupación y tokens semánticos; no se cambia su método ni se sustituye la operación por una redirección visual.
