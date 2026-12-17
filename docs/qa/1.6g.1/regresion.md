# Ejecución parcial en el árbol de trabajo

PHP 8.3.36. Composer test con --testsuite Feature,Architecture,Modules --log-junit .tools/g1/unit.xml. Una ejecución. 1302 casos, 7703 aserciones, 17 errores y 123 fallos. Código 2. Suite Integration excluida por ejecución de migraciones en tests/Support. El número de casos no es comparable con 906. No se cambió runner, pruebas ni esperas. La detección por nombre no confirma cobertura funcional.

| Clase | Satisfactorios | Fallos | Errores | Omitidos |
| --- | --- | --- | --- | --- |
| AccountCenterPresentationTest | 41 | 78 | 1 | 0 |
| AccountDialogPresentationTest | 3 | 0 | 0 | 0 |
| AccountNavigationPlacementTest | 1 | 0 | 0 | 0 |
| AdminComponentsTest | 7 | 0 | 0 | 0 |
| ApiConventionsTest | 29 | 0 | 0 | 0 |
| ApplicationShellPresentationTest | 121 | 0 | 0 | 0 |
| AuthPresentationTest | 2 | 2 | 0 | 0 |
| Block05DiagnosticTest | 3 | 0 | 0 | 0 |
| BootstrapTest | 3 | 0 | 0 | 0 |
| CashCenterPresentationTest | 2 | 0 | 0 | 0 |
| CashCountPresentationTest | 5 | 0 | 0 | 0 |
| CashHistoryFiltersTest | 2 | 0 | 0 | 0 |
| CashHistoryPresentationTest | 15 | 0 | 0 | 0 |
| CashMovementModalTest | 6 | 0 | 0 | 0 |
| CashOpeningFundTest | 18 | 0 | 0 | 0 |
| CashPresentationTest | 6 | 24 | 0 | 0 |
| CashReportPresentationTest | 167 | 0 | 0 | 0 |
| CashSummaryDetailsTest | 2 | 0 | 0 | 0 |
| CatalogDomainTest | 37 | 0 | 0 | 0 |
| CatalogImageProcessingTest | 25 | 0 | 0 | 0 |
| CatalogModalTest | 7 | 0 | 0 | 0 |
| CatalogPresentationTest | 7 | 0 | 0 | 0 |
| CentPrecisionTest | 15 | 0 | 0 | 0 |
| CommercialReportPresentationTest | 96 | 0 | 0 | 0 |
| DecimalDisplayTest | 15 | 0 | 0 | 0 |
| DesignSystemRenderingTest | 6 | 0 | 0 | 0 |
| DiscountArithmeticTest | 22 | 0 | 0 | 0 |
| GroupedNumberExportsTest | 2 | 0 | 0 | 0 |
| GroupedNumbersTest | 11 | 0 | 0 | 0 |
| HeaderAccountPresentationTest | 2 | 0 | 0 | 0 |
| LayoutNavigationTest | 15 | 0 | 0 | 0 |
| LoginRedesignTest | 8 | 0 | 0 | 0 |
| ModuleDependencyTest | 4 | 0 | 0 | 0 |
| ModuleInjectionTest | 1 | 0 | 0 | 0 |
| ModuleRegistrationTest | 2 | 0 | 0 | 0 |
| NestedSqlDeadlockTest | 1 | 0 | 0 | 0 |
| OperationIntentTest | 7 | 0 | 0 | 0 |
| PasswordStrengthTest | 13 | 0 | 0 | 0 |
| PaymentAllocationTest | 19 | 0 | 0 | 0 |
| PosFinancePresentationTest | 41 | 8 | 0 | 0 |
| PosPresentationTest | 0 | 2 | 16 | 0 |
| ReasonsDialogPresentationTest | 2 | 0 | 0 | 0 |
| ReasonsPresentationTest | 0 | 9 | 0 | 0 |
| ReportAdministrationPresentationTest | 20 | 0 | 0 | 0 |
| ReportCriteriaTest | 19 | 0 | 0 | 0 |
| ReportDashboardTest | 185 | 0 | 0 | 0 |
| ReportFiltersTest | 55 | 0 | 0 | 0 |
| ReportGroupsTest | 11 | 0 | 0 | 0 |
| ReportPresentationTest | 20 | 0 | 0 | 0 |
| SalesApiContractTest | 4 | 0 | 0 | 0 |
| SalesDomainTest | 42 | 0 | 0 | 0 |
| SecurityDiagnosticsTest | 1 | 0 | 0 | 0 |
| SqlServerEnvironmentTest | 1 | 0 | 0 | 0 |
| TableOrderTest | 3 | 0 | 0 | 0 |
| TestDatabaseGuardTest | 3 | 0 | 0 | 0 |
| UserCompositionTest | 1 | 0 | 0 | 0 |
| WorkerDiagnosticsTest | 6 | 0 | 0 | 0 |

## Casos afectados por grupo

| Clase | Método | Resultado | Tipo | Casos |
| --- | --- | --- | --- | --- |
| AccountCenterPresentationTest | test_every_form_action_field_csrf_wire_contract_table_and_permission_is_preserved | failure | PHPUnit\Framework\ExpectationFailedException | 75 |
| AccountCenterPresentationTest | test_identity_roles_and_administrative_link_do_not_replace_the_active_employee | error | ErrorException | 1 |
| AccountCenterPresentationTest | test_credential_errors_open_every_ambiguous_form_without_repopulating_secrets | failure | PHPUnit\Framework\ExpectationFailedException | 1 |
| AccountCenterPresentationTest | test_dates_keep_utc_microseconds_original_value_and_server_states | failure | PHPUnit\Framework\ExpectationFailedException | 1 |
| AccountCenterPresentationTest | test_errors_are_focusable_and_associated_without_adding_validation_rules | failure | PHPUnit\Framework\ExpectationFailedException | 1 |
| AuthPresentationTest | test_forms_keep_the_legacy_security_contract | failure | PHPUnit\Framework\ExpectationFailedException | 2 |
| CashPresentationTest | test_cash_presentation_keeps_controls_text_financial_values_and_permission_states | failure | PHPUnit\Framework\ExpectationFailedException | 24 |
| PosFinancePresentationTest | test_financial_presentation_preserves_values_controls_guards_and_escaping | failure | PHPUnit\Framework\ExpectationFailedException | 7 |
| PosFinancePresentationTest | test_only_root_presentation_classes_and_stylesheet_loader_change | failure | PHPUnit\Framework\ExpectationFailedException | 1 |
| PosPresentationTest | test_presentation_preserves_content_actions_bindings_and_guards | error | Illuminate\View\ViewException | 16 |
| PosPresentationTest | test_operational_script_child_keys_and_shared_partials_are_byte_identical | failure | PHPUnit\Framework\ExpectationFailedException | 1 |
| PosPresentationTest | test_only_explicit_presentation_changes_are_present_in_the_component_source | failure | PHPUnit\Framework\ExpectationFailedException | 1 |
| ReasonsPresentationTest | test_presentation_preserves_text_controls_confirmations_and_disabled_fieldsets | failure | PHPUnit\Framework\ExpectationFailedException | 9 |

16 errores al renderizar el POS sin paidId y uno al consultar un nodo ausente de cuenta. Los fallos son discrepancias de aserciones y no 123 incidentes operativos demostrados.

## Inventario por archivo

| Archivo | Indicadores textuales | Métodos test |
| --- | --- | --- |
| tests/Architecture/ModuleDependencyTest.php | — | 4 |
| tests/Feature/AccountCenterPresentationTest.php | Livewire, Seguridad | 6 |
| tests/Feature/AccountDialogPresentationTest.php | Livewire, Seguridad | 2 |
| tests/Feature/AccountNavigationPlacementTest.php | Seguridad | 1 |
| tests/Feature/AdminComponentsTest.php | Livewire | 7 |
| tests/Feature/ApiConventionsTest.php | API, Livewire, Exportación | 14 |
| tests/Feature/ApplicationShellPresentationTest.php | Seguridad | 2 |
| tests/Feature/AuthPresentationTest.php | Livewire, Seguridad | 3 |
| tests/Feature/Block05DiagnosticTest.php | — | 1 |
| tests/Feature/BootstrapTest.php | Livewire | 3 |
| tests/Feature/CashCenterPresentationTest.php | — | 2 |
| tests/Feature/CashCountPresentationTest.php | — | 5 |
| tests/Feature/CashHistoryFiltersTest.php | — | 2 |
| tests/Feature/CashHistoryPresentationTest.php | Livewire, Seguridad | 4 |
| tests/Feature/CashMovementModalTest.php | — | 1 |
| tests/Feature/CashOpeningFundTest.php | — | 2 |
| tests/Feature/CashPresentationTest.php | Livewire, Seguridad | 2 |
| tests/Feature/CashReportPresentationTest.php | Exportación, Seguridad | 8 |
| tests/Feature/CashSummaryDetailsTest.php | — | 2 |
| tests/Feature/CatalogDomainTest.php | — | 8 |
| tests/Feature/CatalogImageProcessingTest.php | — | 11 |
| tests/Feature/CatalogModalTest.php | Livewire | 2 |
| tests/Feature/CatalogPresentationTest.php | Livewire, Seguridad | 2 |
| tests/Feature/CentPrecisionTest.php | — | 5 |
| tests/Feature/CommercialReportPresentationTest.php | Exportación | 7 |
| tests/Feature/DecimalDisplayTest.php | — | 4 |
| tests/Feature/DesignSystemRenderingTest.php | Livewire | 6 |
| tests/Feature/DiscountArithmeticTest.php | — | 3 |
| tests/Feature/GroupedNumberExportsTest.php | Exportación | 2 |
| tests/Feature/GroupedNumbersTest.php | — | 4 |
| tests/Feature/HeaderAccountPresentationTest.php | — | 2 |
| tests/Feature/LayoutNavigationTest.php | Livewire, Seguridad | 4 |
| tests/Feature/LoginRedesignTest.php | Livewire | 4 |
| tests/Feature/ModuleRegistrationTest.php | — | 2 |
| tests/Feature/NestedSqlDeadlockTest.php | — | 1 |
| tests/Feature/OperationIntentTest.php | — | 2 |
| tests/Feature/PasswordStrengthTest.php | — | 2 |
| tests/Feature/PaymentAllocationTest.php | — | 5 |
| tests/Feature/PosFinancePresentationTest.php | Livewire | 2 |
| tests/Feature/PosPresentationTest.php | Livewire, Seguridad | 3 |
| tests/Feature/ReasonsDialogPresentationTest.php | Livewire | 2 |
| tests/Feature/ReasonsPresentationTest.php | Livewire | 1 |
| tests/Feature/ReportAdministrationPresentationTest.php | Exportación | 3 |
| tests/Feature/ReportCriteriaTest.php | — | 4 |
| tests/Feature/ReportDashboardTest.php | Exportación, Seguridad | 6 |
| tests/Feature/ReportFiltersTest.php | — | 2 |
| tests/Feature/ReportGroupsTest.php | Exportación, Seguridad | 3 |
| tests/Feature/ReportPresentationTest.php | Exportación | 3 |
| tests/Feature/SalesApiContractTest.php | — | 4 |
| tests/Feature/SalesDomainTest.php | — | 12 |
| tests/Feature/SecurityDiagnosticsTest.php | API | 1 |
| tests/Feature/SqlServerEnvironmentTest.php | SQL | 1 |
| tests/Feature/TableOrderTest.php | — | 3 |
| tests/Feature/TestDatabaseGuardTest.php | — | 3 |
| tests/Feature/UserCompositionTest.php | — | 1 |
| tests/Feature/WorkerDiagnosticsTest.php | — | 5 |
| tests/Integration/AdminBootstrapAuthenticationTest.php | SQL, Seguridad | 2 |
| tests/Integration/AdvancedSecurityTest.php | API, Livewire, SQL, Seguridad | 23 |
| tests/Integration/AuthenticationTest.php | API, Livewire, SQL, Seguridad | 23 |
| tests/Integration/Block05AcceptanceTest.php | API, SQL, Exportación | 2 |
| tests/Integration/Block05ConcurrencyTest.php | SQL, Exportación, Concurrencia | 1 |
| tests/Integration/Block05ContractEvidenceTest.php | API, SQL | 1 |
| tests/Integration/CashClosingReentrySqlServerTest.php | Livewire, SQL | 3 |
| tests/Integration/CashConcurrencyTest.php | SQL, Concurrencia | 1 |
| tests/Integration/CashCountModalSqlServerTest.php | Livewire, SQL | 4 |
| tests/Integration/CashFinanceConcurrencyTest.php | API, SQL, Concurrencia | 1 |
| tests/Integration/CashFinanceHttpTest.php | API, SQL, Seguridad | 6 |
| tests/Integration/CashFinanceLivewireTest.php | Livewire, SQL, Seguridad | 5 |
| tests/Integration/CashFinanceTest.php | SQL, Seguridad | 6 |
| tests/Integration/CashHistoryFiltersSqlServerTest.php | Livewire, SQL, Seguridad | 3 |
| tests/Integration/CashHttpTest.php | API, Livewire, SQL, Seguridad | 7 |
| tests/Integration/CashMovementModalSqlServerTest.php | Livewire, SQL | 4 |
| tests/Integration/CashPresentationHttpTest.php | SQL | 1 |
| tests/Integration/CashReconciliationConcurrencyTest.php | API, SQL, Concurrencia | 1 |
| tests/Integration/CashReconciliationHttpTest.php | API, SQL, Seguridad | 3 |
| tests/Integration/CashReconciliationLivewireTest.php | Livewire, SQL | 3 |
| tests/Integration/CashReconciliationTest.php | SQL, Seguridad | 12 |
| tests/Integration/CashSummaryDetailsSqlServerTest.php | Livewire, SQL | 2 |
| tests/Integration/CashTest.php | SQL, Seguridad | 11 |
| tests/Integration/CatalogAcceptanceTest.php | API, Livewire, SQL, Exportación | 5 |
| tests/Integration/CatalogHttpTest.php | API, Livewire, SQL, Seguridad | 25 |
| tests/Integration/CatalogImagesTest.php | API, Livewire, SQL, Seguridad | 18 |
| tests/Integration/CatalogPresentationHttpTest.php | SQL | 1 |
| tests/Integration/CatalogTest.php | SQL, Seguridad | 28 |
| tests/Integration/CentPrecisionSqlServerTest.php | Livewire, SQL | 7 |
| tests/Integration/CheckoutConcurrencyTest.php | API, SQL, Concurrencia | 1 |
| tests/Integration/CheckoutHttpTest.php | API, SQL, Seguridad | 4 |
| tests/Integration/CheckoutIntegrityTest.php | SQL | 4 |
| tests/Integration/CheckoutLivewireTest.php | Livewire, SQL, Seguridad | 5 |
| tests/Integration/CheckoutTest.php | SQL | 4 |
| tests/Integration/FinancialCycleTest.php | API, SQL | 3 |
| tests/Integration/FinancialQueryTest.php | SQL | 1 |
| tests/Integration/IdempotencyConcurrencyTest.php | API, SQL, Concurrencia | 1 |
| tests/Integration/IdempotencyDeadlockTest.php | SQL | 1 |
| tests/Integration/IdempotencyTest.php | SQL | 5 |
| tests/Integration/OperationalReportsTest.php | SQL | 12 |
| tests/Integration/PaymentPreparationTest.php | SQL, Seguridad | 1 |
| tests/Integration/PersistenceTest.php | SQL | 5 |
| tests/Integration/PointOfSaleTest.php | Livewire, SQL, Seguridad | 18 |
| tests/Integration/PosFinancePresentationHttpTest.php | SQL | 1 |
| tests/Integration/PosIdempotencyTest.php | Livewire, SQL | 4 |
| tests/Integration/PosPresentationHttpTest.php | SQL | 1 |
| tests/Integration/PreparedSalePaymentTest.php | SQL | 3 |
| tests/Integration/ReasonsPresentationHttpTest.php | SQL | 1 |
| tests/Integration/ReasonTableSortingTest.php | SQL | 2 |
| tests/Integration/ReportAdministrationPresentationHttpTest.php | SQL | 1 |
| tests/Integration/ReportExportsTest.php | SQL, Exportación, Seguridad | 7 |
| tests/Integration/ReportFiltersSqlServerTest.php | SQL | 3 |
| tests/Integration/ReportsConcurrencyTest.php | SQL, Concurrencia | 1 |
| tests/Integration/ReportsHttpTest.php | API, SQL, Exportación, Seguridad | 7 |
| tests/Integration/ReportsPerformanceTest.php | SQL, Exportación | 1 |
| tests/Integration/RootEntrySqlServerTest.php | SQL | 6 |
| tests/Integration/SaleCorrectionsConcurrencyTest.php | API, SQL, Concurrencia | 1 |
| tests/Integration/SaleCorrectionsHttpTest.php | API, SQL, Seguridad | 6 |
| tests/Integration/SaleCorrectionsTest.php | SQL, Seguridad | 21 |
| tests/Integration/SaleCorrectionsWebTest.php | Livewire, SQL, Seguridad | 6 |
| tests/Integration/SaleDiscountsConcurrencyTest.php | API, SQL, Seguridad, Concurrencia | 1 |
| tests/Integration/SaleDiscountsHttpTest.php | API, SQL, Seguridad | 6 |
| tests/Integration/SaleDiscountsPinConcurrencyTest.php | SQL, Concurrencia | 1 |
| tests/Integration/SaleDiscountsTest.php | SQL | 12 |
| tests/Integration/SaleDiscountsWebTest.php | Livewire, SQL | 5 |
| tests/Integration/SaleReasonsConcurrencyTest.php | API, SQL, Seguridad, Concurrencia | 1 |
| tests/Integration/SaleReasonsHttpTest.php | API, SQL | 5 |
| tests/Integration/SaleReasonsTest.php | SQL | 10 |
| tests/Integration/SaleReasonsWebTest.php | Livewire, SQL | 2 |
| tests/Integration/SaleReceiptsConcurrencyTest.php | API, SQL, Concurrencia | 1 |
| tests/Integration/SaleReceiptsHttpTest.php | API, SQL, Seguridad | 8 |
| tests/Integration/SaleReceiptsTest.php | SQL, Seguridad | 14 |
| tests/Integration/SaleReceiptsWebTest.php | SQL | 8 |
| tests/Integration/SalesConcurrencyTest.php | SQL, Concurrencia | 1 |
| tests/Integration/SalesHttpConcurrencyTest.php | API, SQL, Concurrencia | 1 |
| tests/Integration/SalesHttpTest.php | API, SQL, Seguridad | 11 |
| tests/Integration/SalesIdempotencyTest.php | API, SQL, Seguridad | 7 |
| tests/Integration/SalesTest.php | SQL, Seguridad | 26 |
| tests/Integration/TableSortingSqlServerTest.php | Livewire, SQL | 6 |
| tests/Integration/TransactionTest.php | SQL | 7 |
| tests/Integration/UserSecurityTest.php | API, SQL, Seguridad | 17 |

