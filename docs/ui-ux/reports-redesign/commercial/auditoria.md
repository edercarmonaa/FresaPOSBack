# Auditoría y decisiones de las vistas comerciales

08/12/2026. Continuación del rediseño existente; se conserva su documentación histórica y sus componentes.

## Estado inicial

Git limpio, rama `main`, HEAD `9776a231078f4acd61a122b8781bcd34260b2187`. El rediseño de Resumen ya estaba completo: seis parciales Blade, CSS local, iconos, tokens, temas, formularios GET y dos POST de exportación. No hay bibliotecas gráficas que sustituir ni dependencias nuevas necesarias.

Línea base ejecutada antes de cambiar la aplicación: **782 pruebas / 4,619 aserciones** Feature + Architecture; **53 pruebas / 899 aserciones** SQL en cinco clases de reportes. Todas aprobadas. Pint aprobado y Larastan sin errores. Las capturas iniciales detectaron seis fallos visuales del encabezado en Productos, 1920 × 1080, ambos navegadores y los tres temas; sin errores JavaScript.

## Contratos y diferencias reales

| Vista | Métricas y alcance | Filas y filtros |
| --- | --- | --- |
| Ventas | Diez totales de ventas pagadas del conjunto completo; no sumas de página | Operaciones paginadas, con estado; campos de folio, fecha, tipo, mesa actual, empleado, subtotal, descuento, total vigente, estado, sesión de caja, corregida y corrección activa; más detalle autorizado |
| Productos | Unidades e importe bruto antes del descuento de la venta | Agrupación histórica por producto/categoría, nombres históricos y cantidad/importe/participación; solo página actual disponible. Filtros actuales por IDs y nombres conservados |
| Pagos | Diez totales comerciales más pagos aplicados y diferencia de ventas menos pagos | Métodos reales, aplicaciones, importe aplicado y participación del conjunto; registros paginados. Un método selecciona ventas y conserva los componentes de sus pagos mixtos |

Los filtros existentes de las tres vistas incluyen empleado, tipo de venta, método, sesión, producto, categoría y descuento; solo Ventas agrega estado. Se mantienen nombres, valores, opciones, validación de 366 días y selección de fechas según rango. El selector de filas ya tenía asociación nativa con el formulario GET y se conserva. Las pestañas siguen preservando únicamente el rango personalizado y sus fechas originales; no se agrega persistencia nueva de filtros.

PDF hasta 300 filas y Excel hasta 1,000, autorizados por el mecanismo existente y sobre el conjunto filtrado. Se mantienen ambos POST, CSRF, filtros aplicados, límites, auditoría y descarga. No cambian controladores, rutas, dominio, SQL, contratos o generadores.

## Datos disponibles y decisiones

- Ventas: cuatro prioridades (ingreso, ventas pagadas, promedio con ventas cero y descuento); seis indicadores restantes agrupados. Barras independientes de mostrador, mesa y ventas con descuento, sin porcentajes ni suma de categorías solapadas. No se crea una serie por fecha/empleado/estado: los datos completos no están disponibles.
- Productos: dos KPI compactos junto a la visualización. Se representa la cantidad de los registros de la página, en el orden recibido y con su alcance explícito. No se crea un Top global ni se reordena el backend. Importe bruto y nombres/categorías históricos se distinguen expresamente de ingreso neto, utilidad y datos actuales.
- Pagos: cuatro prioridades en un panel de conciliación de ventas con pagos. Cero sin operaciones es neutral; una discrepancia conserva su signo y solo requiere revisión, sin atribuir causas ni confundirla con caja. Ocho indicadores secundarios conservados. La distribución se integra como barras en la tabla, junto a método, aplicaciones, importe y porcentaje, evitando repetir la misma información en otro gráfico. Las filas recibidas incluyen códigos adicionales; no se inventa una lista de métodos.
- Las participaciones provienen del backend. Los SVG usan esos números como ancho en una escala de 100; no se recalculan ni se convierten importes a float. La tabla conserva el valor original. Un porcentaje negativo, superior a 100 o nulo no genera barra. Pagos con total cero/no disponible o porcentajes incompatibles no generan distribución ficticia. Los estados parciales identifican que solo se muestran métodos de una página.
- Etiquetas exclusivamente visuales: Sesión de caja (ID), ID del producto y Diferencia de ventas menos pagos. Los identificadores internos y las exportaciones siguen intactos. El signo monetario negativo usa `-$590.00`, con el mismo formateador, magnitud y precisión.

## Componentes y seguridad

Se reutilizan los seis parciales originales, pestañas, iconos, temas y CSS existente. Solo tres parciales nuevos: celda comercial, vacío contextual y visualización de productos recibidos. No se crean componentes de negocio ni servicios de gráficos. La validación visual de la distribución de pagos se realiza una vez por vista; no se recorre el conjunto completo de filas por cada celda.

Todas las variables se imprimen mediante Blade escapado, incluidos nombres históricos, empleados y métodos en texto o tooltip SVG. Los anchos de participación se limitan a texto decimal validado de 0 a 100; los valores incompatibles siguen visibles como texto. No se añade información restringida ni se suplanta la autorización con CSS.

El aviso de cambios sin consultar es exclusivamente visual: compara FormData con su estado inicial, sin peticiones, consulta automática ni cambios de envío. Los POST de exportación siguen usando los filtros de la consulta ya aplicada; el aviso lo aclara. Los filtros colapsados conservan su envío.

## Encabezado y alcance CSS

La prueba de superposición situó el punto central del encabezado sticky bajo la navegación al desplazar Productos en pantalla de 1920 px. Ambos usaban z-index 20; el menú se pintaba después. Se eleva únicamente el encabezado cuando la página contiene `.ui-report-commercial-page`, sin editar el layout global. La navegación y los otros módulos mantienen sus estilos y su comportamiento.

Los nuevos estilos están acotados a las tres vistas. La tabla conserva todas sus columnas, ordenamiento y enlaces; números a la derecha, participación con valor y barra, y folio fijo en Ventas. El enum real contiene `open`, `paused`, `cancelled`, `closed` y `reopened`; se preserva la etiqueta que la presentación existente devuelve para cada uno, incluido el texto `reopened`, sin inventar una traducción ni añadirlo como filtro nuevo. Los estados desconocidos también se conservan como texto. El desplazamiento horizontal queda dentro de la tabla; no se eliminan columnas.
