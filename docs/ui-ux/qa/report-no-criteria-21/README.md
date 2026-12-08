# Reportes sin Criterios del reporte

08/12/2026: se eliminó exclusivamente la sección con el encabezado «Criterios del reporte» de la vista web compartida por las nueve pantallas. Filtros, indicadores, gráfica, resultados, navegación y exportaciones permanecen intactos. Los metadatos y notas de la API y de los documentos exportados no se modificaron.

Verificación ejecutada:

- Línea base anterior a la edición: 40 pruebas y 392 aserciones de `ReportPresentationTest` y `ReportAdministrationPresentationTest`, aprobadas.
- Validación final con los dos ajustes autorizados: 40 pruebas y 392 aserciones, aprobadas. Solo se retira la sección del HTML histórico esperado mediante `ReportCriteriaExpectations`; la comparación de la vista actual y las demás verificaciones permanecen intactas.
- Renderizado posterior: 54 páginas ficticias (nueve reportes por seis períodos), sin el texto retirado y conservando sus formularios de filtros y tablas.
- Pint y Larastan: salida 0, sin errores.
- `git diff --check`: salida 0; aviso CRLF/LF habitual.
- `/up` local: HTTP 200.

El usuario autorizó [las dos adaptaciones de expectativas](test-proposal.md) mediante «Sí, autorizar esos dos ajustes». Se aplicaron únicamente a los dos archivos indicados, sin editar fixtures históricas. No quedan autorizaciones ni validaciones pendientes para este ajuste. La suite completa y las pruebas SQL no se ejecutaron: el cambio está limitado a la presentación de la sección retirada.

No se realizaron operaciones SQL, cambios de lógica financiera, dependencias, commits ni pushes.
