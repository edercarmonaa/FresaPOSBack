# Integridad operativa y aislamiento

La lectura inicial fue el 2026-12-16T19:24:36+00:00. Se amplió el examen de claves y conciliación a las 2026-12-16T19:26:00+00:00. Se cerró la observación del día el 2026-12-16T19:52:08+00:00 y se repitió el 2026-12-17T15:28:58+00:00. Todas las conexiones operativas del diagnóstico se limitaron a SELECT. Las consultas no forman una instantánea transaccional única.

## Operativa fresapos

Se confirmaron 28 tablas, 18 registros de migraciones, 46 vínculos de FK por columna, cero huérfanos en las uniones examinadas y 82 restricciones FK/CHECK sin marcas de deshabilitación ni falta de confianza. Los metadatos de columnas, índices y restricciones coinciden. No se validó cada expresión CHECK contra todas las filas.

Se compararon COUNT_BIG y CHECKSUM_AGG(BINARY_CHECKSUM(*)) por tabla. Son indicadores de cambio con posibles colisiones, no una garantía criptográfica. No se publican sumas por fila, identificadores de clientes ni importes operativos.

|Tabla|Inicio 16 dic|Fin 16 dic|17 dic|Suma inicial vs. última|
|---|---:|---:|---:|---|
|audit_security_events|272|275|275|Cambió|
|auth_access_sessions|49|50|50|Cambió|
|auth_employee_pins|1|1|1|Igual|
|cash_movements|13|13|13|Igual|
|cash_payment_methods|4|4|4|Igual|
|cash_reconciliations|14|14|14|Igual|
|cash_registers|1|1|1|Igual|
|cash_sessions|15|15|15|Igual|
|catalog_categories|4|4|4|Igual|
|catalog_products|5|5|5|Igual|
|idempotency_records|111|111|111|Igual|
|migrations|18|18|18|Igual|
|model_has_permissions|0|0|0|Igual|
|model_has_roles|1|1|1|Igual|
|permissions|44|44|44|Igual|
|personal_access_tokens|0|0|0|Igual|
|role_has_permissions|81|81|81|Igual|
|roles|4|4|4|Igual|
|sales_corrections|0|0|0|Igual|
|sales_daily_sequences|5|5|5|Igual|
|sales_items|21|21|21|Igual|
|sales_operation_reasons|2|2|2|Igual|
|sales_payments|18|18|18|Igual|
|sales_sales|16|16|16|Igual|
|sales_tables|0|0|0|Igual|
|user_password_histories|2|2|2|Igual|
|user_security_locks|1|1|1|Igual|
|users|1|1|1|Igual|

En 26 tablas coinciden conteo y suma. En las otras dos, el registro de eventos creció en un login, un logout y una revocación de sesión. Hubo una sesión adicional. Es compatible con actividad simultánea ajena a las pruebas. No se atribuye a una persona. El servidor 8080 no respondió inicialmente y respondió más tarde. No se revirtió actividad legítima. Entre el final del día 16 y la verificación del 17 no hubo diferencias en las 28 tablas.

Las 16 ventas estaban cerradas, las 16 tenían folios distintos y en ninguna se encontró diferencia entre total y suma de pagos confirmados. Había 18 pagos, 13 movimientos, 14 cierres con conciliación asociada, una sesión abierta y ninguna corrección operativa. No se recalculó el conteo físico ni se evaluaron correcciones históricas reales inexistentes.

## Metadatos y archivos protegidos

SHA-256 sobre la proyección JSON de metadatos con claves ordenadas. Las tres primeras proyecciones se midieron desde el primer corte y las FK desde la ampliación.

- columns · a6a104c525c36d20405b814c2c5fa74f84dff657a274ae72562fa018c87dfe2a
- constraints · f2ed85c96d4807199fd255b9fc1b0d52e5638fca6e4a7e1efa2f0ab8a9d8b1fb
- indexes · 8b607ab52bfcf9724f0b7ad4f42a8b6c59913dc3c8c963e8c98abf67993fb538
- fk · f45b9bcec32e8d895e883ae2c4c586c384c1b7a2f0bbc70a313bcb1ac547cdff

Los diez SHA-256 protegidos coinciden en los cuatro cortes. Se omiten los valores de archivos de entorno para evitar publicar huellas de material sensible.

- config/session.php · idéntico
- .env · idéntico
- .env.testing · idéntico
- phpstan.neon · idéntico
- phpunit.xml · idéntico
- Modules/Users/config/security.php · idéntico
- config/filesystems.php · idéntico
- composer.lock · idéntico
- config/database.php · idéntico
- composer.json · idéntico

## Entorno de pruebas

Se comprobó DB_NAME() = fresapos_test y cero tablas antes de crear estructuras desechables. En cada petición PHP aislada se comprobó el nombre y se limitó el conjunto de conexiones a sqlsrv_testing. Se usaron sesiones en carpeta separada, caché de proceso, clave de aplicación aleatoria y 127.0.0.1:18761. Solo se reprodujeron columnas, valores por defecto y claves primarias de 27 tablas con datos sintéticos. No se usaron migraciones, restauraciones, filas financieras operativas ni contraseñas reales. El esquema no replica las FK, CHECK ni todos los índices, por lo que los ensayos no certifican sus restricciones ni concurrencia. Los lotes de volumen eran artificiales y no deben usarse como prueba de conciliación.

La primera preparación intentó añadir una clave a la tabla migrations excluida. La transacción se revirtió y se confirmó nuevamente una base vacía. Se corrigió solo el preparador aislado. Se verificó la lista de tablas y la identidad de la muestra antes de retirarla. El control final del 16 y el del 17 informaron cero tablas en fresapos_test. Se detuvo cada servidor auxiliar. No se ejecutaron migraciones operativas, modificaciones de roles reales, commits, pushes ni despliegues.
