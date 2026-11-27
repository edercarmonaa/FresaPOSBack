# Referencias UI-08B

Las cuatro vistas financieras y `pos.blade.php` son copias exactas del inicio de UI-08B. Son referencias de prueba, no vistas operativas.

FixtureData construye contratos y estados ficticios para comparar cobro, motivos, descuentos y correcciones. La vista de reapertura consulta un sustituto del contrato de lectura que devuelve un SaleSnapshot ficticio. No se abre ninguna conexión SQL para estas comparaciones.

La prueba de fuente completa admite exclusivamente la clase raíz nueva de cada panel y el enlace a la hoja CSS. La comparación DOM comprueba todos los atributos excepto clases, así como los textos e importes renderizados. Las acciones financieras reales se validan mediante las pruebas de integración existentes, sin modificarlas.
