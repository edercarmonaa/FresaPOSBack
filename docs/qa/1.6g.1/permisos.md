# Permisos efectivos por rol

Roles web admin (01m75xx7pmkar75nk4wada915k), cashier (01m75xx7veby2vgk2vyt5ngtkz), supervisor (01m75xx7t9cbp9a1w0kkasddn7), waiter (01m75xx7w4a0tzbetk2hmysr2m). Sin permisos directos. SQL confirmó una cuenta activa con rol admin, sin cambio de contraseña pendiente. La matriz enlaza controles principales y referencias literales. No infiere acceso por un permiso aislado. Los permisos compuestos y derivados pueden no figurar en todas sus rutas. Ver detalle de Reports en el diagnóstico.

| Permiso | admin | cashier | supervisor | waiter | Familia | Rutas relacionadas | Referencias fuera de configuración |
| --- | --- | --- | --- | --- | --- | --- | --- |
| audit.view | Sí | — | — | — | audit | sin mapeo directo | sin uso literal detectado |
| cash.administrative.execute | Sí | — | — | — | cash | api/v1/reports/{report}, reports, reports/{report} | ReadReportEmployeeOptions, ReadSalesReports, CorrectionPanel, CheckoutSale, CorrectPaidSale, PreparePayments, QueryOperationalReports |
| cash.close | Sí | Sí | Sí | — | cash | api/v1/cash/sessions/{id}/close | CashClosingPanel, CashDesk, CashClosingRequest, CloseCashSession |
| cash.closings.view | Sí | Sí | Sí | — | cash | api/v1/cash/sessions/history, api/v1/cash/sessions/{id}/reconciliation, api/v1/cash/sessions/{id}/summary | QueryOperationalReports, ReadCashReports, CashClosingPanel, CashDesk, CashClosingRequest, CloseCashSession |
| cash.movements.create | Sí | Sí | Sí | — | cash | api/v1/cash/movements | CashMovementsPanel, CashFinanceRequest, ManageCashMovements |
| cash.open | Sí | Sí | Sí | — | cash | api/v1/cash/sessions | SecurityEvent, CashDesk, CashRequest, ManageCash, account.blade, account-dialogs.blade, EmployeeAccess |
| cash.view | Sí | Sí | Sí | — | cash | api/v1/cash/movements, api/v1/cash/movements/{id}, api/v1/cash/payment-methods, api/v1/cash/payment-methods/{id}, api/v1/cash/registers, api/v1/cash/sessions/current, api/v1/cash/sessions/{id}/pending-sales, cash | point-of-sale.blade, CheckoutPanel, CorrectionPanel, CorrectionRequest, SalesRequest, CheckoutSale, CorrectPaidSale |
| catalog.categories.manage | Sí | — | — | — | catalog | admin/catalog/categories, api/v1/catalog/categories, api/v1/catalog/categories/{id}, api/v1/catalog/categories/{id}/status | navigation.blade, CatalogAccess, CategoryController, CatalogListRequest, CategoryRequest, StatusRequest, ManageCatalog |
| catalog.products.create | Sí | — | — | — | catalog | api/v1/catalog/products | livewire-products.blade, navigation.blade, CatalogAccess, Products, ProductRequest, ManageCatalog, administration-navigation.blade |
| catalog.products.deactivate | Sí | — | — | — | catalog | api/v1/catalog/products/{id}, api/v1/catalog/products/{id}/image | livewire-products.blade, navigation.blade, CatalogAccess, ProductController, Products, ProductRequest, StatusRequest |
| catalog.products.restore | Sí | — | — | — | catalog | api/v1/catalog/products/{id}/restore | livewire-products.blade, navigation.blade, CatalogAccess, ProductController, Products, ManageCatalog, administration-navigation.blade |
| catalog.products.update | Sí | — | — | — | catalog | api/v1/catalog/products/{id}, api/v1/catalog/products/{id}/image, api/v1/catalog/products/{id}/status | livewire-products.blade, navigation.blade, CatalogAccess, ProductController, Products, CatalogImageUploadAccess, ProductImageRequest |
| catalog.products.view | Sí | Sí | Sí | Sí | catalog | admin/catalog/products, api/v1/catalog/products, api/v1/catalog/products/{id}, pos | navigation.blade, PosAccess, navigation.blade, CatalogAccess, CategoryController, ProductController, CatalogListRequest |
| devices.manage | Sí | — | — | — | devices | sin mapeo directo | sin uso literal detectado |
| notifications.critical.resolve | Sí | — | — | — | notifications | sin mapeo directo | sin uso literal detectado |
| notifications.resolve | Sí | — | Sí | — | notifications | sin mapeo directo | sin uso literal detectado |
| notifications.settings.manage | Sí | — | — | — | notifications | sin mapeo directo | sin uso literal detectado |
| notifications.view | Sí | Sí | Sí | Sí | notifications | sin mapeo directo | sin uso literal detectado |
| reports.export | Sí | — | — | — | reports | api/v1/reports/{report}/exports/{format}, reports/{report}/exports/{format} | web, header.blade, ExportOperationalReport, QueryOperationalReports, SecurityEvent |
| reports.view | Sí | — | Sí | — | reports | api/v1/reports/{report}, reports, reports/{report} | ReadReportEmployeeOptions, ReadSalesReports, navigation.blade, QueryOperationalReports, ReadReportCatalogOptions, ReadCashReports |
| roles.permissions.manage | Sí | — | — | — | roles | sin mapeo directo | UserPolicy |
| roles.view | Sí | — | — | — | roles | sin mapeo directo | UserPolicy |
| sales.cancel | Sí | — | Sí | — | sales | api/v1/sales/{id}/cancel | point-of-sale.blade, SaleActionsPanel, SalesRequest, DurableSalesWrites, ManageSaleReasons, ManageSales, SecurityEvent |
| sales.close | Sí | Sí | Sí | — | sales | api/v1/sales/{id}/checkout | point-of-sale.blade, CheckoutPanel, CorrectionPanel, CorrectionRequest, SalesRequest, CheckoutSale, CorrectPaidSale |
| sales.create | Sí | Sí | Sí | Sí | sales | api/v1/sales | point-of-sale.blade, pos-dialogs.blade, PointOfSale, SalesRequest, DurableSalesWrites, ManageSales, EmployeeAccess |
| sales.discounts.apply | Sí | — | Sí | — | sales | api/v1/sales/{id}/discount | point-of-sale.blade, AuthorizedDiscounts, CorrectionPanel, DiscountPanel, SalesRequest, CorrectPaidSale, DurableSalesWrites |
| sales.open.update | Sí | Sí | Sí | Sí | sales | api/v1/sales/{id}/items, api/v1/sales/{id}/items/{itemId}, api/v1/sales/{id}/items/{itemId}/note, api/v1/sales/{id}/items/{itemId}/quantity, api/v1/sales/{id}/note, api/v1/sales/{id}/pause, api/v1/sales/{id}/resume | point-of-sale.blade, AuthorizedDiscounts, CorrectionPanel, DiscountPanel, PointOfSale, SaleActionsPanel, CorrectionRequest |
| sales.reopen | Sí | — | — | — | sales | api/v1/sales/{id}/correction, api/v1/sales/{id}/correction/confirm, api/v1/sales/{id}/correction/discard, api/v1/sales/{id}/corrections, api/v1/sales/{id}/reopen | ReadSalesReports, CorrectionPanel, CorrectionRequest, CorrectPaidSale, QueryOperationalReports |
| sales.special.authorize | Sí | — | Sí | — | sales | sin mapeo directo | point-of-sale.blade, AuthorizedDiscounts, ReadSalesReports, CorrectionPanel, DiscountPanel, SaleActionsPanel, CorrectionRequest |
| sales.view | Sí | Sí | Sí | Sí | sales | admin/sales/reasons, api/v1/sales, api/v1/sales/reasons, api/v1/sales/reasons/{id}, api/v1/sales/reasons/{id}/status, api/v1/sales/tables, api/v1/sales/tables/{id}, api/v1/sales/{id}, api/v1/sales/{id}/items, pos | GenerateSaleReceipt, navigation.blade, reasons-navigation.blade, PosAccess, AuthorizedDiscounts, ReadSalesReports, PointOfSale |
| settings.update | Sí | — | — | — | settings | admin/sales/reasons, api/v1/sales/reasons, api/v1/sales/reasons/{id}, api/v1/sales/reasons/{id}/status, api/v1/sales/tables, api/v1/sales/tables/{id}, api/v1/sales/tables/{id}/status | web, reasons-navigation.blade, ReasonAdministration, ReasonRequest, SalesRequest, ManageSaleReasons, ManageSales |
| settings.view | Sí | — | — | — | settings | sin mapeo directo | sin uso literal detectado |
| system.administrative.execute | Sí | — | — | — | system | sin mapeo directo | sin uso literal detectado |
| system.view | Sí | — | — | — | system | sin mapeo directo | sin uso literal detectado |
| tickets.print | Sí | Sí | Sí | — | tickets | pos/sales/{id}/receipt/print | web, receipt.blade, ReceiptController, GenerateSaleReceipt |
| tickets.settings.manage | Sí | — | — | — | tickets | sin mapeo directo | sin uso literal detectado |
| tickets.view | Sí | Sí | Sí | Sí | tickets | api/v1/sales/folio/{folio}/receipt, api/v1/sales/{id}/receipt, pos/sales/{id}/receipt, pos/sales/{id}/receipt/print | GenerateSaleReceipt, point-of-sale.blade, session-sales.blade, CheckoutPanel |
| users.create | Sí | — | — | — | users | sin mapeo directo | UserPolicy |
| users.delete | Sí | — | — | — | users | sin mapeo directo | UserPolicy |
| users.password.reset | Sí | — | — | — | users | sin mapeo directo | sin uso literal detectado |
| users.roles.assign | Sí | — | — | — | users | sin mapeo directo | UserPolicy |
| users.status | Sí | — | — | — | users | api/v1/auth/users/{userId}/sessions | UserPolicy, v1, livewire-sessions.blade, SessionPolicy |
| users.update | Sí | — | — | — | users | sin mapeo directo | UserPolicy |
| users.view | Sí | — | — | — | users | admin | UserPolicy, navigation.blade, web, account.blade |

