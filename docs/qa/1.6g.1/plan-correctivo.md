# Hallazgos y plan correctivo propuesto

La numeración se conserva para trazabilidad. Conviene ejecutar primero 1.6g.5 porque las exportaciones ya se usan y el defecto es reproducible. Después, 1.6g.2 → 1.6g.3 → 1.6g.4 → 1.6g.6 → 1.6g.7. La navegación mínima debe acompañar cada entrega. Este plan no autoriza cambios.

## Registro de decisiones

|ID|Prioridad|Hallazgo y evidencia|Justificación|
|---|---|---|---|
|H01|P1|F07–F12. Usuarios solo en servicios, sin directorio ni mantenimiento Web.|Impide incorporar, asignar y retirar empleados desde el sistema.|
|H02|P1|F13–F15. Faltan vistas de roles, permisos efectivos y mantenimiento de asignaciones.|El propietario no puede delegar ni comprobar privilegios sin soporte técnico.|
|H03|P1|F24–F25. La administración de mesas existe en API y dominio, sin editor Web. Cero mesas operativas.|El usuario no puede preparar el servicio de mesas desde el navegador.|
|H04|P1|F56–F57. Fallo simultáneo de PDF y Excel al perder acceso a temporales. [Evidencias](diagnostico.md).|Bloquea ambos formatos en el entorno afectado incluso con tres filas. El máximo de filas es un control aparte.|
|H05|P2|F06, F17 y F61. Accesos por ULID, sin directorio, restablecimiento administrativo ni visor de eventos.|Dificulta investigar incidentes. Definir los procedimientos y alcance de consulta antes de exponer datos.|
|H06|P2|F58. Enlace de supervisor a Reportes con 403 reproducido.|El menú promete una tarea que la autorización impide. El servidor sí negó el acceso.|
|H07|P2|F35, F62–F63. Sin administración general de caja física y configuración. Datos comerciales opcionales vacíos.|Dependencia de soporte para configurar el establecimiento. No implican error de cálculo ni invalidez fiscal demostrada.|
|H08|P2|[Regresión](regresion.md) con 123 fallos y 17 errores, concentrados en presentación.|Impide usar el resultado como garantía de aceptación. Hay que separar defectos de interfaz de contratos de prueba obsoletos.|
|H09|P3|F64. Inicio de cuenta y entradas de Administración que conducen a funciones distintas.|La orientación puede mejorar. Un dashboard nuevo requiere aprobación de alcance.|

No se demostró un P0. El resultado no equivale a una certificación de seguridad, integridad contable o disponibilidad. Los límites de sesiones, rechazo de mesa ocupada y topes de exportación son controles deliberados.

## Criterios de salida por etapa

### 1.6g.5 · Reportes · P1 · H04

- **Objetivo y alcance.** Restablecer descargas en el arranque normal de Windows y precisar el error seguro cuando el temporal no sea utilizable. Comprobar primero el entorno efectivo del servidor y contrastarlo con el ensayo del filtro.
- **Dependencias y riesgo.** PHP y permisos del proceso. Evitar directorios públicos o compartidos sin aislamiento, archivos residuales y filtración de rutas. No cambiar conciliación, permisos, fórmulas ni límites sin decisión.
- **Aceptación.** Los nueve informes se consultan y descargan desde menú, API y navegador con las mismas cifras autorizadas. Abrir los archivos. Repetir límites, rangos vacíos, folios, nombres especiales, 403, errores de escritura y registro de generación. Validar tras reiniciar con el procedimiento normal y comprobar Excel de escritorio cuando esté disponible.

### 1.6g.2 · Usuarios y empleados · P1 · H01

- **Objetivo y alcance.** Directorio con búsqueda, estado, orden y páginas. Alta, detalle, edición, activación y desactivación mediante UserAdministration. Incorporar entrada de menú y enlace desde sesiones.
- **Dependencias y riesgo.** Policies y contratos existentes. Evitar bloqueo del último administrador, autoescalada y exposición de credenciales. Excluir eliminación irreversible y creación libre de perfiles.
- **Aceptación.** Administrador completa el ciclo de empleado por Web. Perfiles sin permiso reciben rechazo al entrar directamente o invocar acciones. Verificar persistencia, historial, sesiones y mensajes en móvil.

### 1.6g.3 · Roles, permisos y seguridad · P1 · H02 y H05

- **Objetivo y alcance.** Consultar perfiles, origen de permisos y asignaciones. Relacionar sesiones y revocaciones con empleados localizables. Definir visor de auditoría de solo lectura y procedimiento de recuperación.
- **Dependencias y riesgo.** Requiere directorio. Preservar guard web, invariantes de admin, auditoría y revocación. Excluir visualización de PIN, contraseñas y tokens, creación libre sin decisión y concesión automática de privilegios.
- **Aceptación.** Probar cambios permitidos y prohibidos, último administrador, rechazo de contexto antiguo, límites de sesión, consulta por nombre y eventos sin secretos. Aprobar expresamente qué perfiles administran seguridad.

### 1.6g.4 · Mesas · P1 · H03

- **Objetivo y alcance.** Listado, búsqueda, orden, estado, alta y edición desde Administración vinculados al selector del POS.
- **Dependencias y riesgo.** Sales y settings.update. Preservar identificadores, ventas vinculadas y guardas de ocupación. Excluir mapas, traslados, división y borrado histórico.
- **Aceptación.** Alta visible en POS, cambio de orden y nombre, mesa ocupada protegida, liberación al cerrar, desactivación de mesa libre, roles negativos y auditoría.

### 1.6g.6 · Navegación y configuración · P2 · H06, H07 y H09

- **Objetivo y alcance.** Unificar entradas administrativas, ofrecer accesos por capacidad efectiva, distinguir caja operativa de parámetros y acordar identidad comercial.
- **Dependencias y riesgo.** Pantallas anteriores y decisión sobre reportes del supervisor. Evitar elevar permisos para arreglar visibilidad. Excluir datos empresariales inventados, multicaja y dashboard sin aprobación.
- **Aceptación.** Cuatro perfiles encuentran sus tareas en las cuatro resoluciones. Sin enlaces visibles que conduzcan a 403 por diseño. URLs directas no autorizadas siguen protegidas. Verificar teclado, foco, menú móvil y rotulación de sesiones.

### 1.6g.7 · Aceptación integral · P1 como puerta de salida · H01–H09

- **Objetivo y alcance.** Resolver cada diferencia de cobertura, revisar los 15 escenarios J y validar tareas completas con propietario y perfiles separados.
- **Dependencias y riesgo.** Entorno aislado y autorización explícita para la preparación de integración que requiera migraciones. Conservar seguridad y reglas financieras al conciliar pruebas. Excluir despliegue y avance automático a 1.7b.
- **Aceptación.** Regresión trazable sin fallos pendientes de diagnóstico, contratos OpenAPI contrastados con respuestas reales, totales y archivos contrastados, pruebas de errores y recuperación, auditorías saneadas, integridad comparada. Registrar por separado impresora física, Excel y destino de alojamiento. No promover mientras existan P0 o P1 abiertos.
