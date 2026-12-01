# Ajuste puntual de prueba protegida

Fecha: 01/12/2026. Autorización expresa recibida y ajuste aplicado; véase [el registro](authorization.md).

El formulario de movimiento de efectivo pasa de estar dentro de la página a un diálogo nativo. Un botón «Nuevo movimiento» lo abre; sus únicas acciones son «Confirmar movimiento» y «Cancelar».

El encargo original protege las «Pruebas funcionales existentes». Se solicita modificar únicamente `tests/Feature/CashPresentationTest.php`:

- En los casos de `movements-panel`, comparar el mismo contrato existente después de retirar exclusivamente las diferencias autorizadas de contenedor: envoltorio `dialog`, título nuevo, botón de apertura y copia de errores dentro del modal.
- Excluir de esa comparación el botón antiguo «Preparar otro movimiento» y su sustituto «Cancelar». Las pruebas nuevas comprobarán por separado apertura, sus dos botones, cancelación, limpieza, errores y restricciones de permisos.
- Conservar la comparación exacta de campos, nombres y valores, formulario y submit, historial, importes, estados de permiso y mensajes. No normalizar ni eliminar esos datos.
- Mantener intactos los casos de apertura, arqueo ciego y cierre; mantener las comprobaciones byte a byte del script operativo y claves de componentes.

No se modificarán fixtures históricas ni otras pruebas existentes. Las pruebas SQL existentes de movimientos e idempotencia se ejecutarán sin cambios. Se agregarán pruebas nuevas para confirmar que cancelar no registra dinero, que un error conserva los campos y que un movimiento confirmado limpia el formulario sin duplicar sus efectos.
