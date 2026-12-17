# Evidencias de la auditoría 1.6g.1

[Informe maestro](../../entrega-1.6g.1.md) · [Matriz de 72 escenarios](matriz-funcional.md) · [Hallazgos y plan](plan-correctivo.md)

## Cómo consultar la evidencia

|Pregunta|Fuente|
|---|---|
|¿Qué se registró y qué se puede abrir?|[Módulos](modulos.md), [rutas](rutas.md), [vistas y componentes](interfaces.md), [esquema](esquema.md)|
|¿Qué puede hacer cada perfil?|[Permisos](permisos.md), [resultados por rol](roles.md) y [diagnóstico](diagnostico.md)|
|¿Qué ocurrió al exportar?|[Comparación Web y API](exportaciones.md), [error HTTP](evidencias/temporal.json), [control de procesos](evidencias/entorno.json), [lectores](evidencias/archivos.json) y [libros](evidencias/libros.json)|
|¿Qué pruebas existen y cuáles fallaron?|[Índice histórico](historia.md), [regresión y archivos de prueba](regresion.md) y [comprobación de integridad](integridad.md) y [resultados de servicios](evidencias/servicios.json)|

## Recorrido de Chrome

El servidor aislado se usó el 16 de diciembre de 2026. Las capturas y los identificadores de transacciones son de prueba. En [web.json](evidencias/web.json) figuran rutas, estado, destino, rol, descargas y errores HTTP. Las capturas sin sufijo de tamaño corresponden a 1440 × 900 salvo que se indique otro formato. Los sufijos 1024, 768 y 390 corresponden a 1024 × 768, 768 × 1024 y 390 × 844. Las series reducidas se concentraron en cuenta, POS, productos, caja y reportes.

- [Inicio administrador](evidencias/admin-inicio.png), [supervisor](evidencias/supervisor-inicio.png), [cajero](evidencias/cashier-inicio.png), [mesero](evidencias/waiter-inicio.png) y [menú móvil](evidencias/flujo-movil.png).
- [Accesos administrativos](evidencias/flujo-sesiones.png), [mesas en POS](evidencias/flujo-mesa.png), [cobro](evidencias/flujo-cobro.png), [historial](evidencias/flujo-historial.png) y [ticket](evidencias/flujo-ticket.png).
- [Error PDF](evidencias/temporal-pdf.png), [error Excel](evidencias/temporal-xlsx.png), [entrada de supervisor](evidencias/flujo-menu-supervisor.png) y [rechazo del servidor](evidencias/flujo-supervisor-reportes.png).
- [Flujos iniciales](evidencias/flujos.json), [continuación](evidencias/flujo2.json), [arqueo](evidencias/supervisor.json) y [verificación del menú](evidencias/supervisor-menu.json).

Los intentos con selector sin coincidencia se conservan para trazabilidad. No cuentan como defecto por sí solos. Los registros generados no incluyen tokens ni credenciales. La prueba de impresión interceptó la llamada del navegador. La validación de PDFs comprobó contenido estructural, sin certificar composición visual o impresión térmica.
