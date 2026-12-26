# Centro de cuenta y seguridad

Las capturas corresponden a Chrome con usuarios y sesiones de prueba en SQL Server. Los formularios se capturaron con los campos sensibles vacíos.

| Pestaña | Captura |
| --- | --- |
| Mi cuenta | [Empleado activo, roles y acceso administrativo](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/account-redesign/definitivo/capturas/01-mi-cuenta.png) |
| Seguridad | [Contraseña, PIN y deshabilitación](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/account-redesign/definitivo/capturas/02-seguridad.png) |
| Terminal | [Autorización y cambio de empleado](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/account-redesign/definitivo/capturas/03-terminal.png) |
| Sesiones | [Consulta, tabla y revocaciones](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/account-redesign/definitivo/capturas/04-sesiones.png) |

| Diálogo | Captura |
| --- | --- |
| Cambiar contraseña | [Contraseña](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/account-redesign/definitivo/capturas/05-password.png) |
| Configurar PIN | [PIN personal](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/account-redesign/definitivo/capturas/06-pin.png) |
| Deshabilitar PIN | [Deshabilitación de PIN](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/account-redesign/definitivo/capturas/07-disable-pin.png) |
| Autorizar terminal | [Autorización](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/account-redesign/definitivo/capturas/08-authorize-terminal.png) |
| Cambiar empleado | [Cambio de empleado](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/account-redesign/definitivo/capturas/09-employee.png) |

## Implementación

- Las pestañas de la vista de cuenta ya no delegan la navegación a anclas. El script interpreta el fragmento, actualiza un único panel y conserva la navegación del navegador.
- Los formularios conservan sus POST, nombres de campos y CSRF. Al volver de una validación, el script recupera exclusivamente la operación presentada. Para esto guarda en la pestaña del navegador solo el identificador de la operación.
- El formulario de contraseña es compartido entre el diálogo de Mi cuenta y la pantalla obligatoria. El controlador solo añade la confirmación visual tras completar el cambio.
- La tabla compartida conserva Livewire y mantiene el valor original de cada fecha UTC, con sus fracciones, en el marcado accesible.

## Archivos

| Área | Archivos |
| --- | --- |
| Vistas de Auth | account.blade.php, password.blade.php y livewire-sessions.blade.php |
| Parciales de Auth | account-assets.blade.php, account-dialogs.blade.php, account-field.blade.php, account-operation.blade.php, password-form.blade.php y session-date.blade.php |
| Interacción y estilo | account-center.js, account-center.css y auth.css |
| Confirmación de contraseña | WebAuthenticationController.php |
| Cobertura nueva | AccountDialogPresentationTest.php |

Las comprobaciones y limitaciones se detallan en los registros de [Chrome](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/account-redesign/definitivo/navegador.log), [integración SQL](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/account-redesign/definitivo/integracion-sql.log) y [suite general](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/account-redesign/definitivo/phpunit-resumen.log).
