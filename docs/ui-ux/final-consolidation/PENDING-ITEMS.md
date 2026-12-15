# Pendientes de FresaPOS

| Prioridad | Pendiente | Alcance |
| --- | --- | --- |
| Bloqueantes para producción | Ninguno detectado en las comprobaciones de esta entrega. | La decisión de despliegue requiere su validación en el entorno de destino. |
| Importantes para operación | Probar impresora térmica de 80 mm y caja táctil en los equipos de operación. | El navegador local permite revisar el documento, pero el resultado físico depende del controlador y la impresora. |
| Mejoras futuras | Verificar el flujo completo con Safari, Firefox y lectores de pantalla reales. | La revisión actual usó Chrome en Windows y teclado. |
| Mejoras futuras | Reintegrar el registro maestro al repositorio si se vuelve a habilitar como documento vivo. | La ruta de consolidación estaba ausente en el estado inicial de esta entrega. La evidencia de navegación conservada se reutilizó desde el respaldo local. |
| Ajustes menores | Precisar la aserción de navegación tras PIN. | El caso reproducido en HEAD busca el texto «Administración». Debería comprobar el enlace administrativo y el acceso directo, conservando la prueba de rechazo del snapshot anterior. |
| Ajustes menores | Completar pruebas visuales de estados poco frecuentes, incluidos ausencia de red y confirmaciones de cada variante. | Se revisaron estados y tamaños representativos. Los ensayos de SQL Server cubren por separado las operaciones seleccionadas. |

Azure SQL y cPanel quedan pendientes de verificación en destino. Los ajustes de presentación no requieren migraciones.
