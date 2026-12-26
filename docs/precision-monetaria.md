# Precisión monetaria y captura

Decisión autorizada el 01/12/2026. Evidencia y permisos: [decimal-06](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/decimal-06/authorization.md).

## Operaciones nuevas

Las ventas nuevas utilizan centavos y redondeo de mitades hacia arriba. El precio unitario se redondea antes de multiplicar por la cantidad entera; el descuento porcentual se redondea antes de restarlo del subtotal. Ejemplo aprobado: subtotal 1.10, descuento del 5 % = 0.06 y total 1.04. Los pagos y el efectivo recibido de estas ventas deben representar centavos completos; el cambio se calcula exactamente. No se usan `float` para los cálculos monetarios.

`DecimalAmount::cents()` realiza la conversión exacta; `SaleTotals` aplica la política de cada venta. Cotización, cobro y confirmación de correcciones transmiten esa misma política a `PaymentAllocation`. Las correcciones de ventas nuevas conservan centavos, pagos originales, folio y primer cierre.

## Registros históricos

La columna nullable `sales_sales.monetary_scale` identifica la política: NULL o 4 conserva la regla histórica; 2 identifica centavos. La migración `2026_12_01_000020_version_sale_monetary_precision.php` añade la columna sin rellenar filas existentes y después crea un DEFAULT 2 para futuras inserciones. Las restricciones SQL validan el descuento según la versión y exigen subtotal, descuento y total en centavos para versión 2. Un trigger impide cambiar la versión de una venta.

Las instantáneas JSON antiguas que no contienen `monetaryScale` siguen decodificándose como versión 4. Su revisión HMAC conserva la representación anterior. Los importes confirmados, documentos y pagos no se recalculan. La corrección de una venta histórica conserva su versión original.

Una venta histórica abierta cuyo saldo tenga fracciones de centavo no puede cobrarse con captura de dos decimales. El POS muestra un impedimento explícito; no cambia silenciosamente su saldo. La inspección local encontró cero ventas abiertas o pausadas con ese problema. Si aparece un caso histórico distinto, requiere una decisión autorizada específica. Las intenciones ya enviadas conservan su payload original para su recuperación idempotente.

Los precios históricos de catálogo con más precisión se muestran con dos decimales. Editar otro campo o una imagen conserva el precio original si el usuario no modifica el precio. Cuando se usa ese producto en una venta nueva, se toma una instantánea del precio redondeado a centavos sin reescribir el catálogo.

## Captura y presentación

Los formularios web de catálogo, apertura de caja, movimientos, arqueo, descuentos fijos, cobro y cobro adicional aceptan de cero a dos posiciones decimales, punto decimal y hasta quince enteros. El HTML incluye `pattern` y `maxlength`; la validación del servidor rechaza más decimales antes de crear una intención financiera. Los porcentajes de descuento continúan siendo enteros de 1 a 100 y las unidades de productos continúan siendo enteras.

`DecimalDisplay` presenta las cantidades decimales con dos posiciones, incluidos negativos, acarreo y valores que superen PHP_INT_MAX. Se aplica explícitamente a los campos numéricos; no transforma notas libres, identificadores, fechas, claves de formularios ni coordenadas de gráficos.

Caja, POS, catálogo, correcciones, tickets, reportes web y PDF muestran dos decimales. XLSX conserva el valor numérico original y aplica formato de dos decimales. Por ello los agregados históricos pueden diferir de la suma de sus filas visualmente redondeadas: no se altera la evidencia para forzar una conciliación visual. Para nuevas ventas el precio, descuento y total concilian en centavos.

## Compatibilidad técnica

El almacenamiento SQL continúa siendo `decimal(19,4)` y los contratos JSON conservan sus cadenas canónicas de cuatro posiciones. Por ejemplo, un pago de la versión 2 puede serializarse como `1.0400`, pero no admite un valor significativo `1.0401`. Las APIs históricas y el catálogo conservan su contrato técnico; la restricción textual de captura a dos dígitos se aplica a los formularios web. No se reduce la escala de columnas ni se convierten los registros existentes.

En un entorno autorizado, el comando para aplicar solo esta migración es el siguiente.

```bash
php artisan migrate --path=Modules/Sales/database/migrations/2026_12_01_000020_version_sale_monetary_precision.php
```

No usar rollback sobre `fresapos`. El método `down` está restringido a bases `_test` y además rechaza eliminar la versión si existen ventas de centavos. Las suites SQL históricas que construyen deliberadamente el esquema anterior siguen ejercitando la versión 4; `CentPrecisionSqlServerTest` instala la migración nueva y comprueba la versión 2 y su convivencia con la historia.

SQL Server Express local fue verificado. La ejecución en Azure SQL y cPanel continúa pendiente; no se conectó a Azure ni se modificaron credenciales o archivos de entorno.
