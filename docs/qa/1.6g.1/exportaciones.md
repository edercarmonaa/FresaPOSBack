# Descargas desde Chrome y peticiones REST

Perfil QA administrador. Consulta GET indicada. Formulario de la cabecera POST /reports/{report}/exports/{format} con CSRF y filtros resueltos. La API usa el mismo sufijo bajo /api/v1 y token independiente. La columna filas procede del total paginado de la API. El número de filas HTML incluye avisos de vacío y no mide el archivo. Los índices n de web.json indican días hacia atrás desde 2026-12-16. Las descargas y sus homólogas api- se verificaron en archivos.json.

| GET y filtros | Filas | Formato | Web | API | Archivo Web | MIME |
| --- | --- | --- | --- | --- | --- | --- |
| /reports/summary | 1 | pdf | 200 | 200 | summary-0.pdf | application/pdf |
| /reports/summary | 1 | xlsx | 200 | 200 | summary-0.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/sales | 3 | pdf | 200 | 200 | sales-0.pdf | application/pdf |
| /reports/sales | 3 | xlsx | 200 | 200 | sales-0.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/products | 1 | pdf | 200 | 200 | products-0.pdf | application/pdf |
| /reports/products | 1 | xlsx | 200 | 200 | products-0.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/payments | 1 | pdf | 200 | 200 | payments-0.pdf | application/pdf |
| /reports/payments | 1 | xlsx | 200 | 200 | payments-0.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/cash-movements | 0 | pdf | 200 | 200 | cash-movements-0.pdf | application/pdf |
| /reports/cash-movements | 0 | xlsx | 200 | 200 | cash-movements-0.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/cash-sessions | 1 | pdf | 200 | 200 | cash-sessions-0.pdf | application/pdf |
| /reports/cash-sessions | 1 | xlsx | 200 | 200 | cash-sessions-0.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/cash-reconciliations | 0 | pdf | 200 | 200 | cash-reconciliations-0.pdf | application/pdf |
| /reports/cash-reconciliations | 0 | xlsx | 200 | 200 | cash-reconciliations-0.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/discounts | 0 | pdf | 200 | 200 | discounts-0.pdf | application/pdf |
| /reports/discounts | 0 | xlsx | 200 | 200 | discounts-0.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/corrections | 0 | pdf | 200 | 200 | corrections-0.pdf | application/pdf |
| /reports/corrections | 0 | xlsx | 200 | 200 | corrections-0.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/summary?range=custom&from=2026-12-15&until=2026-12-15 | 0 | pdf | 200 | 200 | summary-1.pdf | application/pdf |
| /reports/summary?range=custom&from=2026-12-15&until=2026-12-15 | 0 | xlsx | 200 | 200 | summary-1.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/sales?range=custom&from=2026-12-15&until=2026-12-15 | 0 | pdf | 200 | 200 | sales-1.pdf | application/pdf |
| /reports/sales?range=custom&from=2026-12-15&until=2026-12-15 | 0 | xlsx | 200 | 200 | sales-1.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/products?range=custom&from=2026-12-15&until=2026-12-15 | 0 | pdf | 200 | 200 | products-1.pdf | application/pdf |
| /reports/products?range=custom&from=2026-12-15&until=2026-12-15 | 0 | xlsx | 200 | 200 | products-1.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/payments?range=custom&from=2026-12-15&until=2026-12-15 | 0 | pdf | 200 | 200 | payments-1.pdf | application/pdf |
| /reports/payments?range=custom&from=2026-12-15&until=2026-12-15 | 0 | xlsx | 200 | 200 | payments-1.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/cash-movements?range=custom&from=2026-12-15&until=2026-12-15 | 0 | pdf | 200 | 200 | cash-movements-1.pdf | application/pdf |
| /reports/cash-movements?range=custom&from=2026-12-15&until=2026-12-15 | 0 | xlsx | 200 | 200 | cash-movements-1.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/cash-sessions?range=custom&from=2026-12-15&until=2026-12-15 | 0 | pdf | 200 | 200 | cash-sessions-1.pdf | application/pdf |
| /reports/cash-sessions?range=custom&from=2026-12-15&until=2026-12-15 | 0 | xlsx | 200 | 200 | cash-sessions-1.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/cash-reconciliations?range=custom&from=2026-12-15&until=2026-12-15 | 0 | pdf | 200 | 200 | cash-reconciliations-1.pdf | application/pdf |
| /reports/cash-reconciliations?range=custom&from=2026-12-15&until=2026-12-15 | 0 | xlsx | 200 | 200 | cash-reconciliations-1.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/discounts?range=custom&from=2026-12-15&until=2026-12-15 | 0 | pdf | 200 | 200 | discounts-1.pdf | application/pdf |
| /reports/discounts?range=custom&from=2026-12-15&until=2026-12-15 | 0 | xlsx | 200 | 200 | discounts-1.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/corrections?range=custom&from=2026-12-15&until=2026-12-15 | 0 | pdf | 200 | 200 | corrections-1.pdf | application/pdf |
| /reports/corrections?range=custom&from=2026-12-15&until=2026-12-15 | 0 | xlsx | 200 | 200 | corrections-1.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/sales?range=custom&from=2026-12-14&until=2026-12-14 | 1 | pdf | 200 | 200 | sales-2.pdf | application/pdf |
| /reports/sales?range=custom&from=2026-12-14&until=2026-12-14 | 1 | xlsx | 200 | 200 | sales-2.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/sales?range=custom&from=2026-12-13&until=2026-12-13 | 300 | pdf | 200 | 200 | sales-3.pdf | application/pdf |
| /reports/sales?range=custom&from=2026-12-13&until=2026-12-13 | 300 | xlsx | 200 | 200 | sales-3.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/sales?range=custom&from=2026-12-12&until=2026-12-12 | 301 | pdf | deshabilitado | 422 | — | — |
| /reports/sales?range=custom&from=2026-12-12&until=2026-12-12 | 301 | xlsx | 200 | 200 | sales-4.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/sales?range=custom&from=2026-12-11&until=2026-12-11 | 1000 | pdf | deshabilitado | 422 | — | — |
| /reports/sales?range=custom&from=2026-12-11&until=2026-12-11 | 1000 | xlsx | 200 | 200 | sales-5.xlsx | application/vnd.openxmlformats-officedocument.spreadsheetml.sheet |
| /reports/sales?range=custom&from=2026-12-10&until=2026-12-10 | 1001 | pdf | deshabilitado | 422 | — | — |
| /reports/sales?range=custom&from=2026-12-10&until=2026-12-10 | 1001 | xlsx | deshabilitado | 422 | — | — |

## Acceso acumulativo y orden

Se agrega reports.export para los dos formatos. No existe permiso independiente PDF/XLSX.

| Informe | Consulta | Orden admitido |
| --- | --- | --- |
| summary | reports.view + cash.administrative.execute + sales.view + cash.view + cash.closings.view | business_date, income, paid_sales |
| sales | reports.view + cash.administrative.execute + sales.view | occurred_at, total, folio |
| products | reports.view + cash.administrative.execute + sales.view | quantity, amount, product_name |
| payments | reports.view + cash.administrative.execute + sales.view | amount, operations, method |
| cash-movements | reports.view + cash.administrative.execute + cash.view | occurred_at, amount |
| cash-sessions | reports.view + cash.administrative.execute + cash.view + cash.closings.view | opened_at, closed_at, opening_fund |
| cash-reconciliations | reports.view + cash.administrative.execute + cash.view + cash.closings.view | closed_at, difference, expected_cash |
| discounts | reports.view + cash.administrative.execute + sales.view | occurred_at, total, folio |
| corrections | reports.view + cash.administrative.execute + sales.view + sales.reopen + sales.special.authorize | occurred_at, folio |

