# FresaPOSBack · Entrega 1.6g.2

## Prueba desde el navegador

Entra en [FresaPOS](http://127.0.0.1:8080/login) y abre **Administración**. Para ensayar cambios utiliza datos aislados. Los cambios de rol afectan a todos sus integrantes.

| Opción | Cómo comprobarla | Acceso |
|---|---|---|
| [Usuarios](http://127.0.0.1:8080/admin/users) | Crea un empleado con contraseña temporal, abre su ficha, edita el nombre, asigna un rol y filtra por nombre, rol y estado. Desactívalo y actívalo. Revisa los permisos directos y los heredados. | `users.view` y permiso específico por operación. Las asignaciones requieren también `roles.view`. |
| [Roles y permisos](http://127.0.0.1:8080/admin/roles) | Elige Administrador, Supervisor, Cajero o Mesero. Revisa los 44 permisos agrupados y confirma una modificación en el rol de prueba. Comprueba el resultado en la ficha del empleado. | `roles.view` y para escribir `roles.permissions.manage`. |
| [Seguridad](http://127.0.0.1:8080/admin) | Abre **Buscar empleado → Ver usuario → Ver sesiones**. Revoca un acceso de prueba y recarga la otra sesión. Revisa [Actividad y auditoría](http://127.0.0.1:8080/admin/activity). | `users.view` para el centro, `users.status` para accesos ajenos y `audit.view` para eventos. |
| [Mesas](http://127.0.0.1:8080/admin/tables) | Crea una mesa libre, cambia la posición y el estado con **Editar**. Actívala y ve a **Punto de venta → Mesas → Ver mesas**. Prueba los filtros y el orden en los encabezados. | `sales.view` y `settings.update`. El POS conserva sus permisos propios. |

El directorio y las mesas permiten buscar, ordenar y paginar. Las fichas están en `/admin/users/{id}`. El restablecimiento exige `users.password.reset`, aplica el historial, obliga a cambiar la contraseña al entrar e invalida sesiones, tokens y PIN. El cambio propio sigue en Mi cuenta. Se conserva al último administrador, se impide delegar permisos que el operador no tiene y se protege la edición de mesas ocupadas o desactualizadas. No hay borrado desde estas vistas ni alta libre de roles.

## Implementación y comprobaciones

- Usuarios y permisos usan `AdministrationController`, `UserAdministration`, `ManageUsers`, `PasswordHistoryService`, las políticas vigentes y Spatie. Seguridad reutiliza `Sessions`, `SessionRegistry` y `UserAccessChanged`. `ActivityController` limita los campos y resuelve nombres mediante el contrato de Core implementado por Users.
- Mesas usa `TableAdministrationController`, `SalesOperations`, `TableQuery`, `CoordinateSalesWrite` y `SalesRevision`. Se actualizaron las rutas y vistas de los módulos, la navegación de Administración, los componentes Blade `management` y `directory` y `public/css/ui/management.css`.
- Se adaptaron los selectores y contratos antiguos de cuenta, sesiones, caja, motivos, cobro y POS. Las referencias de presentación en `tests/Fixtures/Redesign` proceden del rediseño previo de la revisión `57b6080`. Se ajustaron el inventario de controladores y los destinos protegidos después del cambio de menú. Se conservaron las pruebas de mutaciones, permisos, importes y arqueo ciego.
- `AdministrationWebTest` cubre altas, edición, estados, credenciales, permisos, último administrador, rechazo de elevación, auditoría y edición obsoleta de mesas en SQL Server.
- En Chrome con `fresapos_test` se probaron usuarios, permisos, revocación y redirección al login, auditoría, creación, edición y reactivación de mesa y su aparición en POS. El mesero recibió 403 en las cinco rutas administrativas. Se retiraron las tablas y sesiones de prueba del navegador.

## Regresión y pendientes

Pint, Larastan y Composer pasaron. Windows reinició durante la primera ejecución completa. Se verificó que los restos pertenecían a `CatalogImagesTest` y se retiraron con las reversiones de prueba exclusivamente en `fresapos_test`. El entorno de pruebas quedó con cero tablas.

| Ejecución | Resultado |
|---|---|
| `php .tools/composer.phar test` con registro JUnit | 1.998 pruebas, 19.995 aserciones y dos fallos. |
| `php vendor/bin/phpunit --filter "SaleCorrectionsWebTest\|SaleReasonsHttpTest\|AdministrationWebTest"` | 17 pruebas y 399 aserciones correctas tras ajustar únicamente las dos pruebas fallidas. |
| `php .tools/composer.phar lint`, `analyse` y `validate` | Correctos. |

El caso de cambio por PIN ahora solicita la venta pagada por enlace explícito, comprueba que el TPV nuevo queda limpio y mantiene el rechazo de la sesión anterior. El caso de motivos exige escala histórica de cuatro decimales y reconstruye la firma sin el campo de escala posterior. No se modificaron cálculos ni firmas productivas. Al conciliar ambos registros por clase y caso, los 1.998 casos tienen resultado satisfactorio con 20.015 aserciones. Después de estos dos ajustes se repitieron las tres clases indicadas.

La comparación de conteos y sumas de comprobación de las 28 tablas de `fresapos` mostró actividad web durante la validación. Hubo una sesión nueva y dos altas de mesas, con tres eventos de auditoría. Se conservaron. Las otras 25 tablas, incluidas identidades, ventas y pagos, no mostraron diferencias. Las escrituras de prueba se hicieron en `fresapos_test`.

La revisión de infraestructura PDF/XLSX de 1.6g.1 continúa pendiente por alcance. No se aplicaron migraciones operativas, cambios de entorno ni despliegues.
