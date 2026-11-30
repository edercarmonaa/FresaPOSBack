# Excepción autorizada para la prueba histórica de navegación

Fecha: 30/11/2026.

Se solicitó permiso para ajustar únicamente la expectativa de Mi cuenta en `tests/Feature/LayoutNavigationTest.php`, porque la comparación histórica exigía el enlace duplicado que la reubicación elimina. El responsable respondió: **«Sí, autorizar ese ajuste»**.

Se aplica solo la eliminación de la repetición de `[route('auth.account'), 'Mi cuenta']` en los destinos esperados. Se conservan todos los demás destinos, sus duplicados, perfiles de permisos, contextos y comprobaciones de la prueba. Una prueba nueva exige ubicación dentro de Administración y unicidad para los perfiles que ya tenían acceso.

El [diff](legacy-test-proposal.patch) registra el cambio aplicado. La comprobación inicial del archivo de propuesta con `git apply --check` no se aplicó sobre los finales de línea recibidos; la modificación autorizada se realizó directamente con un parche acotado al mismo bloque, sin cambios adicionales en la prueba.
