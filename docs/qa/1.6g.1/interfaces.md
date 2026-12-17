# Vistas y componentes

Controles detectados en fuente, incluidas parciales. Las relaciones funcionales están en la matriz y los resultados en roles.

| Archivo | Rutas referenciadas | Controles | Métodos públicos |
| --- | --- | --- | --- |
| Modules/Tickets/resources/views/error.blade.php | sales.pos | — | — |
| Modules/Tickets/resources/views/receipt.blade.php | tickets.preview, tickets.print, sales.pos | <form | — |
| Modules/Sales/resources/views/navigation.blade.php | sales.pos, auth.admin | @can | — |
| Modules/Sales/resources/views/pos.blade.php | — | — | — |
| Modules/Sales/resources/views/reasons-navigation.blade.php | sales.reasons | @can | — |
| Modules/Sales/resources/views/reasons.blade.php | — | — | — |
| Modules/Sales/resources/views/livewire/checkout-panel.blade.php | tickets.preview | <form, wire:click, wire:submit | — |
| Modules/Sales/resources/views/livewire/correction-panel.blade.php | — | <form, wire:click, wire:submit | — |
| Modules/Sales/resources/views/livewire/discount-panel.blade.php | — | <form, wire:click, wire:submit | — |
| Modules/Sales/resources/views/livewire/point-of-sale.blade.php | auth.account, cash.desk, tickets.preview, tickets.preview, login | dialog, pagination, wire:click, @can | — |
| Modules/Sales/resources/views/livewire/reason-administration.blade.php | — | dialog, pagination, wire:click, filter | — |
| Modules/Sales/resources/views/livewire/sale-actions-panel.blade.php | — | <form, wire:click, wire:submit | — |
| Modules/Sales/resources/views/partials/pagination.blade.php | — | wire:click | — |
| Modules/Sales/resources/views/partials/pos-dialogs.blade.php | — | <form, dialog, pagination, wire:click, wire:submit, @error | — |
| Modules/Sales/resources/views/partials/pos-network.blade.php | login | — | — |
| Modules/Sales/resources/views/partials/reason-dialog.blade.php | — | <form, dialog, wire:click, wire:submit | — |
| Modules/Sales/resources/views/partials/session-sales.blade.php | tickets.preview | <table, pagination, wire:click, filter | — |
| Modules/Sales/resources/views/partials/styles.blade.php | — | — | — |
| Modules/Sales/app/Http/Livewire/CheckoutPanel.php | — | filter | refreshTicket, mount, openCheckout, addPayment, removePayment, updated, calculate, confirmCheckout, queryCheckout, render |
| Modules/Sales/app/Http/Livewire/CorrectionPanel.php | — | — | mount, prepare, addPayment, removePayment, calculate, updated, submit, queryOperation, goPage, updatedSearch, render |
| Modules/Sales/app/Http/Livewire/DiscountPanel.php | — | — | mount, refreshTicket, prepare, calculate, confirm, queryOperation, updated, render |
| Modules/Sales/app/Http/Livewire/PointOfSale.php | — | — | mount, updated, selectMode, showManagement, sortBy, clearSalesFilters, selectCounterState, clearSale, selectSale, selectTable, refreshSale, checkoutFinished, resolveIntent, startSale, selectCategory, clearSearch, gotoPage, chooseProduct, addProduct, editItem, adjustQuantity, saveQuantity, saveItemNote, saveSaleNote, pauseSale, resumeSale, render |
| Modules/Sales/app/Http/Livewire/ReasonAdministration.php | — | filter | mount, create, edit, changeStatus, closeForm, save, queryOperation, sortBy, render, updated |
| Modules/Sales/app/Http/Livewire/SaleActionsPanel.php | — | — | refreshTicket, mount, prepareRemoval, prepareCancellation, reasonPage, confirmOperation, queryOperation, render |
| Modules/Reports/resources/views/error.blade.php | reports.index | — | — |
| Modules/Reports/resources/views/index.blade.php | sales.pos, cash.desk, reports.show, reports.show | <table, filter | — |
| Modules/Reports/resources/views/navigation.blade.php | reports.index, reports.show, report | @can | — |
| Modules/Reports/resources/views/pdf.blade.php | — | <table, filter | — |
| Modules/Reports/resources/views/tabs.blade.php | reports.show | filter | — |
| Modules/Reports/resources/views/partials/cash-cell.blade.php | — | — | — |
| Modules/Reports/resources/views/partials/cash-context.blade.php | — | — | — |
| Modules/Reports/resources/views/partials/cash-empty.blade.php | — | — | — |
| Modules/Reports/resources/views/partials/commercial-cell.blade.php | — | — | — |
| Modules/Reports/resources/views/partials/commercial-empty.blade.php | — | — | — |
| Modules/Reports/resources/views/partials/date-fields.blade.php | — | filter | — |
| Modules/Reports/resources/views/partials/filter-field.blade.php | — | filter | — |
| Modules/Reports/resources/views/partials/filters.blade.php | reports.show, reports.show | <form, filter | — |
| Modules/Reports/resources/views/partials/header.blade.php | reports.export | <form, filter, @can | — |
| Modules/Reports/resources/views/partials/income-chart.blade.php | — | — | — |
| Modules/Reports/resources/views/partials/indicators.blade.php | — | — | — |
| Modules/Reports/resources/views/partials/metric.blade.php | — | — | — |
| Modules/Reports/resources/views/partials/product-visual.blade.php | — | — | — |
| Modules/Catalog/resources/views/categories.blade.php | — | — | — |
| Modules/Catalog/resources/views/field-error.blade.php | — | — | — |
| Modules/Catalog/resources/views/livewire-categories.blade.php | — | <form, dialog, pagination, wire:click, wire:submit, filter | — |
| Modules/Catalog/resources/views/livewire-products.blade.php | — | <form, dialog, pagination, wire:click, wire:submit, filter, @can | — |
| Modules/Catalog/resources/views/navigation.blade.php | catalog.products, catalog.categories | @can | — |
| Modules/Catalog/resources/views/pagination.blade.php | — | pagination, wire:click | — |
| Modules/Catalog/resources/views/products.blade.php | — | — | — |
| Modules/Catalog/app/Http/Livewire/CatalogScreen.php | — | filter | updated, gotoPage, closeForm |
| Modules/Catalog/app/Http/Livewire/Categories.php | — | pagination, filter | create, edit, save, toggle, remove, sortBy, render |
| Modules/Catalog/app/Http/Livewire/Products.php | — | pagination, filter | _startUpload, _finishUpload, updatedImage, clearUpload, removeImage, closeForm, updatedPrice, create, edit, save, toggle, remove, restore, sortBy, render |
| Modules/Cash/resources/views/desk.blade.php | — | — | — |
| Modules/Cash/resources/views/navigation.blade.php | cash.desk | @can | — |
| Modules/Cash/resources/views/livewire/cash-desk.blade.php | login | <form, dialog, wire:click, wire:submit | — |
| Modules/Cash/resources/views/livewire/closing-panel.blade.php | sales.pos, sales.pos | <form, <table, dialog, wire:click, wire:submit, filter | — |
| Modules/Cash/resources/views/livewire/movements-panel.blade.php | — | <form, <table, dialog, wire:click, wire:submit | — |
| Modules/Cash/resources/views/partials/closing-receipt.blade.php | — | dialog | — |
| Modules/Cash/app/Http/Livewire/CashClosingPanel.php | — | filter | mount, beginClosing, confirmClosing, queryClosing, cancelClosing, showClosing, filterHistory, clearFilters, changePage, sortBy, render |
| Modules/Cash/app/Http/Livewire/CashDesk.php | — | — | beginBlindCount, closingConfirmed, cancelBlindCount, mount, refreshState, openSession, render |
| Modules/Cash/app/Http/Livewire/CashMovementsPanel.php | — | — | mount, resolveMovement, openMovement, cancelMovement, prepareMovement, recordMovement, changePage, sortBy, render |
| Modules/Auth/resources/views/account.blade.php | auth.admin, auth.web.logout | <form, dialog, @can | — |
| Modules/Auth/resources/views/admin.blade.php | auth.account | — | — |
| Modules/Auth/resources/views/livewire-login.blade.php | auth.web.login | <form, wire:submit, @error | — |
| Modules/Auth/resources/views/livewire-sessions.blade.php | — | <form, <table, wire:click, wire:submit, @error, @can | — |
| Modules/Auth/resources/views/login.blade.php | — | — | — |
| Modules/Auth/resources/views/password.blade.php | auth.web.logout | <form | — |
| Modules/Auth/resources/views/partials/account-assets.blade.php | — | — | — |
| Modules/Auth/resources/views/partials/account-dialogs.blade.php | — | <form, dialog | — |
| Modules/Auth/resources/views/partials/account-field.blade.php | — | @error | — |
| Modules/Auth/resources/views/partials/account-operation.blade.php | — | dialog | — |
| Modules/Auth/resources/views/partials/password-form.blade.php | auth.password.update | <form, dialog | — |
| Modules/Auth/resources/views/partials/session-date.blade.php | — | — | — |
| Modules/Auth/app/Http/Livewire/Login.php | — | — | login, render |
| Modules/Auth/app/Http/Livewire/Sessions.php | — | — | consult, revoke, revokeAll, revokeOthers, sortBy, render |
| resources/views/welcome.blade.php | — | — | — |
| resources/views/errors/401.blade.php | — | — | — |
| resources/views/errors/402.blade.php | — | — | — |
| resources/views/errors/403.blade.php | — | — | — |
| resources/views/errors/404.blade.php | — | — | — |
| resources/views/errors/419.blade.php | — | — | — |
| resources/views/errors/429.blade.php | — | — | — |
| resources/views/errors/500.blade.php | — | — | — |
| resources/views/errors/503.blade.php | — | — | — |
| resources/views/errors/minimal.blade.php | — | — | — |
| resources/views/layouts/app.blade.php | — | — | — |
| resources/views/layouts/partials/administration-navigation.blade.php | auth.account | — | — |
| resources/views/layouts/partials/favicon.blade.php | — | — | — |
| resources/views/layouts/partials/header.blade.php | auth.web.logout | <form, dialog | — |
| resources/views/layouts/partials/navigation.blade.php | — | — | — |
| resources/views/layouts/partials/preferences.blade.php | — | dialog | — |
| resources/views/components/ui/admin-assets.blade.php | — | — | — |
| resources/views/components/ui/alert.blade.php | — | — | — |
| resources/views/components/ui/badge.blade.php | — | — | — |
| resources/views/components/ui/button.blade.php | — | — | — |
| resources/views/components/ui/card.blade.php | — | — | — |
| resources/views/components/ui/dialog.blade.php | — | dialog | — |
| resources/views/components/ui/field.blade.php | — | — | — |
| resources/views/components/ui/filters.blade.php | — | filter | — |
| resources/views/components/ui/icon.blade.php | — | — | — |
| resources/views/components/ui/input.blade.php | — | — | — |
| resources/views/components/ui/nav-group.blade.php | — | — | — |
| resources/views/components/ui/notification.blade.php | — | — | — |
| resources/views/components/ui/pagination.blade.php | — | pagination | — |
| resources/views/components/ui/select.blade.php | — | — | — |
| resources/views/components/ui/state.blade.php | — | — | — |
| resources/views/components/ui/table.blade.php | — | <table | — |
| resources/views/components/ui/textarea.blade.php | — | — | — |

