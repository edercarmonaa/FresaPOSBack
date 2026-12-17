# Perfiles sintéticos

Mismas asignaciones del guard web observadas en SQL. Login web y API por perfil. Enlace en HTML significa que existe en el DOM del inicio, no que el submenú esté expandido. HTTP 200 acredita lectura, no todas las acciones. Origen local 127.0.0.1 puerto 18761.

| Rol | Ruta | Acción | Permiso o requisito | Enlace | HTTP | Destino | Título |
| --- | --- | --- | --- | --- | --- | --- | --- |
| admin | / | Entrar por GET | sesión | en HTML | 200 | /account | Centro de cuenta y seguridad |
| admin | /admin | Entrar por GET | users.view | en HTML | 200 | /admin | Acceso administrativo |
| admin | /admin/catalog/categories | Entrar por GET | catalog.categories.manage | en HTML | 200 | /admin/catalog/categories | Categorías |
| admin | /admin/catalog/products | Entrar por GET | catalog.products.view + escritura | en HTML | 200 | /admin/catalog/products | Productos |
| admin | /admin/sales/reasons | Entrar por GET | settings.update + sales.view | en HTML | 200 | /admin/sales/reasons | Motivos autorizados de ventas |
| admin | /cash | Entrar por GET | cash.view | en HTML | 200 | /cash | Centro de operaciones de caja |
| admin | /pos | Entrar por GET | sales.view + catalog.products.view | en HTML | 200 | /pos | Tu espacio de venta |
| admin | /reports | Entrar por GET | reports.view + cash.administrative.execute + sales.view + cash.view + cash.closings.view | en HTML | 200 | /reports | Resumen de operaciones |
| admin | /api/v1/auth/me | GET | identidad vigente y contexto | API | 200 | — | — |
| admin | /api/v1/sales/tables | GET | sales.view | API | 200 | — | — |
| admin | /api/v1/catalog/products | GET | catalog.products.view | API | 200 | — | — |
| admin | /api/v1/cash/registers | GET | cash.view | API | 200 | — | — |
| admin | /api/v1/reports/summary | GET | Reports, ver detalle | API | 200 | — | — |
| admin | /api/v1/reports/sales/exports/pdf | POST | Reports, ver detalle | API | 200 | — | — |
| supervisor | / | Entrar por GET | sesión | en HTML | 200 | /account | Centro de cuenta y seguridad |
| supervisor | /admin | Entrar por GET | users.view | sin enlace en cuenta | 403 | /admin | 403 |
| supervisor | /admin/catalog/categories | Entrar por GET | catalog.categories.manage | sin enlace en cuenta | 403 | /admin/catalog/categories | 403 |
| supervisor | /admin/catalog/products | Entrar por GET | catalog.products.view + escritura | sin enlace en cuenta | 403 | /admin/catalog/products | 403 |
| supervisor | /admin/sales/reasons | Entrar por GET | settings.update + sales.view | sin enlace en cuenta | 403 | /admin/sales/reasons | 403 |
| supervisor | /cash | Entrar por GET | cash.view | en HTML | 200 | /cash | Centro de operaciones de caja |
| supervisor | /pos | Entrar por GET | sales.view + catalog.products.view | en HTML | 200 | /pos | Tu espacio de venta |
| supervisor | /reports | Entrar por GET | reports.view + cash.administrative.execute + sales.view + cash.view + cash.closings.view | en HTML | 403 | /reports | Reportes |
| supervisor | /api/v1/auth/me | GET | identidad vigente y contexto | API | 200 | — | — |
| supervisor | /api/v1/sales/tables | GET | sales.view | API | 200 | — | — |
| supervisor | /api/v1/catalog/products | GET | catalog.products.view | API | 200 | — | — |
| supervisor | /api/v1/cash/registers | GET | cash.view | API | 200 | — | — |
| supervisor | /api/v1/reports/summary | GET | Reports, ver detalle | API | 403 | — | — |
| supervisor | /api/v1/reports/sales/exports/pdf | POST | Reports, ver detalle | API | 403 | — | — |
| cashier | / | Entrar por GET | sesión | en HTML | 200 | /account | Centro de cuenta y seguridad |
| cashier | /admin | Entrar por GET | users.view | sin enlace en cuenta | 403 | /admin | 403 |
| cashier | /admin/catalog/categories | Entrar por GET | catalog.categories.manage | sin enlace en cuenta | 403 | /admin/catalog/categories | 403 |
| cashier | /admin/catalog/products | Entrar por GET | catalog.products.view + escritura | sin enlace en cuenta | 403 | /admin/catalog/products | 403 |
| cashier | /admin/sales/reasons | Entrar por GET | settings.update + sales.view | sin enlace en cuenta | 403 | /admin/sales/reasons | 403 |
| cashier | /cash | Entrar por GET | cash.view | en HTML | 200 | /cash | Centro de operaciones de caja |
| cashier | /pos | Entrar por GET | sales.view + catalog.products.view | en HTML | 200 | /pos | Tu espacio de venta |
| cashier | /reports | Entrar por GET | reports.view + cash.administrative.execute + sales.view + cash.view + cash.closings.view | sin enlace en cuenta | 403 | /reports | Reportes |
| cashier | /api/v1/auth/me | GET | identidad vigente y contexto | API | 200 | — | — |
| cashier | /api/v1/sales/tables | GET | sales.view | API | 200 | — | — |
| cashier | /api/v1/catalog/products | GET | catalog.products.view | API | 200 | — | — |
| cashier | /api/v1/cash/registers | GET | cash.view | API | 200 | — | — |
| cashier | /api/v1/reports/summary | GET | Reports, ver detalle | API | 403 | — | — |
| cashier | /api/v1/reports/sales/exports/pdf | POST | Reports, ver detalle | API | 403 | — | — |
| waiter | / | Entrar por GET | sesión | en HTML | 200 | /account | Centro de cuenta y seguridad |
| waiter | /admin | Entrar por GET | users.view | sin enlace en cuenta | 403 | /admin | 403 |
| waiter | /admin/catalog/categories | Entrar por GET | catalog.categories.manage | sin enlace en cuenta | 403 | /admin/catalog/categories | 403 |
| waiter | /admin/catalog/products | Entrar por GET | catalog.products.view + escritura | sin enlace en cuenta | 403 | /admin/catalog/products | 403 |
| waiter | /admin/sales/reasons | Entrar por GET | settings.update + sales.view | sin enlace en cuenta | 403 | /admin/sales/reasons | 403 |
| waiter | /cash | Entrar por GET | cash.view | sin enlace en cuenta | 403 | /cash | 403 |
| waiter | /pos | Entrar por GET | sales.view + catalog.products.view | en HTML | 200 | /pos | Tu espacio de venta |
| waiter | /reports | Entrar por GET | reports.view + cash.administrative.execute + sales.view + cash.view + cash.closings.view | sin enlace en cuenta | 403 | /reports | Reportes |
| waiter | /api/v1/auth/me | GET | identidad vigente y contexto | API | 200 | — | — |
| waiter | /api/v1/sales/tables | GET | sales.view | API | 200 | — | — |
| waiter | /api/v1/catalog/products | GET | catalog.products.view | API | 200 | — | — |
| waiter | /api/v1/cash/registers | GET | cash.view | API | 403 | — | — |
| waiter | /api/v1/reports/summary | GET | Reports, ver detalle | API | 403 | — | — |
| waiter | /api/v1/reports/sales/exports/pdf | POST | Reports, ver detalle | API | 403 | — | — |

## Navegación por contexto

| Rol | Inicio tras login | Login API | Enlaces en cuenta | Enlaces en POS |
| --- | --- | --- | --- | --- |
| admin | /account | 200 | /account, /, /pos, /admin, /cash, /admin/catalog/products, /admin/catalog/categories, /admin/sales/reasons, /reports, /reports/sales, /reports/cash-movements | /pos, /, /admin, /cash, /account, /login |
| supervisor | /account | 200 | /account, /, /pos, /cash, /reports, /reports/sales, /reports/cash-movements | /pos, /, /cash, /account, /login |
| cashier | /account | 200 | /account, /, /pos, /cash | /pos, /, /cash, /account, /login |
| waiter | /account | 200 | /account, /, /pos | /pos, /, /account, /login |

## Vistas de tamaño reducido

| Ancho | Ruta | HTTP | Desbordamiento global |
| --- | --- | --- | --- |
| 1024 | /account | 200 | False |
| 1024 | /pos | 200 | False |
| 1024 | /admin/catalog/products | 200 | False |
| 1024 | /cash | 200 | False |
| 1024 | /reports | 200 | False |
| 768 | /account | 200 | False |
| 768 | /pos | 200 | False |
| 768 | /admin/catalog/products | 200 | False |
| 768 | /cash | 200 | False |
| 768 | /reports | 200 | False |
| 390 | /account | 200 | False |
| 390 | /pos | 200 | False |
| 390 | /admin/catalog/products | 200 | False |
| 390 | /cash | 200 | False |
| 390 | /reports | 200 | False |

