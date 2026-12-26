# Inventario final de vistas y justificación

57 vistas existentes, inventario de cierre. Las referencias de QA cubren estados de familias, no acreditan cada recorrido autenticado. Las salidas excluidas y componentes compartidos se justifican expresamente.

| Archivo | Superficie / ruta | Evidencia / alcance |
|---|---|---|
| `Modules/Auth/resources/views/account.blade.php` | /login, /account, /admin, /auth/password | UI-04/UI-09/UI-10; Inicio/Acceso públicos comprobados en navegador; estados autenticados por HTTP/pruebas |
| `Modules/Auth/resources/views/admin.blade.php` | /login, /account, /admin, /auth/password | UI-04/UI-09/UI-10; Inicio/Acceso públicos comprobados en navegador; estados autenticados por HTTP/pruebas |
| `Modules/Auth/resources/views/livewire-login.blade.php` | /login, /account, /admin, /auth/password | UI-04/UI-09/UI-10; Inicio/Acceso públicos comprobados en navegador; estados autenticados por HTTP/pruebas |
| `Modules/Auth/resources/views/livewire-sessions.blade.php` | /login, /account, /admin, /auth/password | UI-04/UI-09/UI-10; Inicio/Acceso públicos comprobados en navegador; estados autenticados por HTTP/pruebas |
| `Modules/Auth/resources/views/login.blade.php` | /login, /account, /admin, /auth/password | UI-04/UI-09/UI-10; Inicio/Acceso públicos comprobados en navegador; estados autenticados por HTTP/pruebas |
| `Modules/Auth/resources/views/password.blade.php` | /login, /account, /admin, /auth/password | UI-04/UI-09/UI-10; Inicio/Acceso públicos comprobados en navegador; estados autenticados por HTTP/pruebas |
| `Modules/Cash/resources/views/desk.blade.php` | /cash | UI-07C; 12 estados de referencia; pruebas de caja y presentación |
| `Modules/Cash/resources/views/livewire/cash-desk.blade.php` | /cash | UI-07C; 12 estados de referencia; pruebas de caja y presentación |
| `Modules/Cash/resources/views/livewire/closing-panel.blade.php` | /cash | UI-07C; 12 estados de referencia; pruebas de caja y presentación |
| `Modules/Cash/resources/views/livewire/movements-panel.blade.php` | /cash | UI-07C; 12 estados de referencia; pruebas de caja y presentación |
| `Modules/Cash/resources/views/navigation.blade.php` | /cash | UI-07C; 12 estados de referencia; pruebas de caja y presentación |
| `Modules/Catalog/resources/views/categories.blade.php` | /admin/catalog/categories, /admin/catalog/products | UI-07A; fixtures de listas/formularios; prueba HTTP y suite completa |
| `Modules/Catalog/resources/views/field-error.blade.php` | /admin/catalog/categories, /admin/catalog/products | UI-07A; fixtures de listas/formularios; prueba HTTP y suite completa |
| `Modules/Catalog/resources/views/livewire-categories.blade.php` | /admin/catalog/categories, /admin/catalog/products | UI-07A; fixtures de listas/formularios; prueba HTTP y suite completa |
| `Modules/Catalog/resources/views/livewire-products.blade.php` | /admin/catalog/categories, /admin/catalog/products | UI-07A; fixtures de listas/formularios; prueba HTTP y suite completa |
| `Modules/Catalog/resources/views/navigation.blade.php` | /admin/catalog/categories, /admin/catalog/products | UI-07A; fixtures de listas/formularios; prueba HTTP y suite completa |
| `Modules/Catalog/resources/views/pagination.blade.php` | /admin/catalog/categories, /admin/catalog/products | UI-07A; fixtures de listas/formularios; prueba HTTP y suite completa |
| `Modules/Catalog/resources/views/products.blade.php` | /admin/catalog/categories, /admin/catalog/products | UI-07A; fixtures de listas/formularios; prueba HTTP y suite completa |
| `Modules/Reports/resources/views/error.blade.php` | /reports, /reports/{report} | UI-07D; 19 referencias; permisos, variantes y exports mediante pruebas; PDF/XLSX sin rediseño |
| `Modules/Reports/resources/views/index.blade.php` | /reports, /reports/{report} | UI-07D; 19 referencias; permisos, variantes y exports mediante pruebas; PDF/XLSX sin rediseño |
| `Modules/Reports/resources/views/navigation.blade.php` | /reports, /reports/{report} | UI-07D; 19 referencias; permisos, variantes y exports mediante pruebas; PDF/XLSX sin rediseño |
| `Modules/Reports/resources/views/pdf.blade.php` | Ticket o PDF | Fuera de edición y revisión visual integral; fuentes preservadas |
| `Modules/Sales/resources/views/livewire/checkout-panel.blade.php` | /pos / navegación de ventas | UI-08A/UI-08B; 16 + 48 referencias; estados financieros aislados, no E2E autenticado integral |
| `Modules/Sales/resources/views/livewire/correction-panel.blade.php` | /pos / navegación de ventas | UI-08A/UI-08B; 16 + 48 referencias; estados financieros aislados, no E2E autenticado integral |
| `Modules/Sales/resources/views/livewire/discount-panel.blade.php` | /pos / navegación de ventas | UI-08A/UI-08B; 16 + 48 referencias; estados financieros aislados, no E2E autenticado integral |
| `Modules/Sales/resources/views/livewire/point-of-sale.blade.php` | /pos / navegación de ventas | UI-08A/UI-08B; 16 + 48 referencias; estados financieros aislados, no E2E autenticado integral |
| `Modules/Sales/resources/views/livewire/reason-administration.blade.php` | /admin/sales/reasons / navegación de motivos | UI-07B; 9 referencias; pruebas de presentación y permisos |
| `Modules/Sales/resources/views/livewire/sale-actions-panel.blade.php` | /pos / navegación de ventas | UI-08A/UI-08B; 16 + 48 referencias; estados financieros aislados, no E2E autenticado integral |
| `Modules/Sales/resources/views/navigation.blade.php` | /pos / navegación de ventas | UI-08A/UI-08B; 16 + 48 referencias; estados financieros aislados, no E2E autenticado integral |
| `Modules/Sales/resources/views/partials/pagination.blade.php` | /pos / navegación de ventas | UI-08A/UI-08B; 16 + 48 referencias; estados financieros aislados, no E2E autenticado integral |
| `Modules/Sales/resources/views/partials/styles.blade.php` | /pos / navegación de ventas | UI-08A/UI-08B; 16 + 48 referencias; estados financieros aislados, no E2E autenticado integral |
| `Modules/Sales/resources/views/pos.blade.php` | /pos / navegación de ventas | UI-08A/UI-08B; 16 + 48 referencias; estados financieros aislados, no E2E autenticado integral |
| `Modules/Sales/resources/views/reasons-navigation.blade.php` | /admin/sales/reasons / navegación de motivos | UI-07B; 9 referencias; pruebas de presentación y permisos |
| `Modules/Sales/resources/views/reasons.blade.php` | /admin/sales/reasons / navegación de motivos | UI-07B; 9 referencias; pruebas de presentación y permisos |
| `Modules/Tickets/resources/views/error.blade.php` | / | Inicio público en Chrome y Edge, claro/oscuro/automático |
| `Modules/Tickets/resources/views/receipt.blade.php` | Ticket o PDF | Fuera de edición y revisión visual integral; fuentes preservadas |
| `resources/views/components/ui/admin-assets.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/alert.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/badge.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/button.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/card.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/dialog.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/field.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/filters.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/icon.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/input.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/notification.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/pagination.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/select.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/state.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/table.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/components/ui/textarea.blade.php` | Componente compartido | UI-02/UI-06: catálogo y pruebas de render; no pantalla de negocio independiente |
| `resources/views/layouts/app.blade.php` | Layout / navegación compartida | UI-03, UI-09, UI-10; temas, permisos de navegación, teclado y CSS |
| `resources/views/layouts/partials/header.blade.php` | Layout / navegación compartida | UI-03, UI-09, UI-10; temas, permisos de navegación, teclado y CSS |
| `resources/views/layouts/partials/navigation.blade.php` | Layout / navegación compartida | UI-03, UI-09, UI-10; temas, permisos de navegación, teclado y CSS |
| `resources/views/layouts/partials/preferences.blade.php` | Layout / navegación compartida | UI-03, UI-09, UI-10; temas, permisos de navegación, teclado y CSS |
| `resources/views/welcome.blade.php` | / | Inicio público en Chrome y Edge, claro/oscuro/automático |

[Matriz por pantalla y requisito](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-11/traceability.csv) · [Inventario con hashes](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-11/view-inventory.json).

UI-11 añade 22 comprobaciones Auth autenticadas en SQL independiente: login Livewire, lectura de Mi cuenta, Administración y Cambio de contraseña, temas y logout. No equivale a enviar esos formularios ni a un flujo financiero autenticado.
