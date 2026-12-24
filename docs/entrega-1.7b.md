# Entrega 1.7b — preparación de v1.0.0

**ETAPA 1.7b: BLOQUEADA.** Preparación local disponible. No autorizar producción con la regresión incompleta. [Procedimiento y fuentes](despliegue-azure.md).

## Cambios y diagnóstico

- VERSION contiene 1.0.0. README.md y CHANGELOG.md identifican v1.0.0 como prevista. No se creó etiqueta, commit, release ni push. Sin cambios en composer.lock, dependencias, módulos comerciales o interfaces.
- El requisito ~8.3.0 impide pasar directamente a PHP 8.4. El proyecto usa Blade, Livewire y recursos públicos ya compilados sin pipeline Vite. La instalación Linux de producción y las rutas de módulos funcionaron distinguiendo mayúsculas. No se añadió Docker.
- .env.production.example y deploy/azure/{nginx.conf,start.sh,check.php,open.sh} preparan HTTPS, origen protegido, cierre persistente, verificación de SQL y apertura controlada. Laravel Filesystem conserva datos en /home/fresapos/storage, separado del código. Sin evidencia de un flujo de logotipo que pueda validarse actualmente.
- deploy/azure/worker.mjs es una propuesta para integrar manualmente. bootstrap/app.php, config/azure.php y app/Http/SchedulerTick.php registran POST interno sin sesión, con HMAC por minuto, bloqueo, rechazo de repetidos y proceso limitado. Conserva la compactación y retención actuales.
- .github/workflows/deploy-azure.yml y deploy/azure/{package.sh,archive.py} separan construcción desde etiqueta autorizada y publicación OIDC. Cierre, confirmación de recuperación, migraciones, seeders y apertura requieren intervención desde el entorno autorizado. La casilla de mantenimiento es una declaración del operador, no una lectura remota.
- Se reutilizan migraciones, SecuritySeeder, comandos de caja y users:provision-admin interactivo. Cuatro roles y 44 permisos en el catálogo. Sin datos de desarrollo, contraseñas iniciales ni rollback destructivo.

## Evidencia local

Ubuntu 24.04, PHP 8.3.6, extensiones Microsoft 5.13.3 NTS. Herramientas temporales en /tmp. Instalación inicial de diagnóstico sin exigir los dos drivers. Después se cargaron ambos y se instaló producción desde lock sin excepciones. No se verificó una conexión ODBC.

| Comprobación | Resultado |
|---|---|
| composer validate --strict y check-platform-reqs | Correctos tras cargar los drivers |
| composer test (única regresión completa) | 2005 pruebas, 1308 aprobadas, 8796 aserciones, 697 errores, cero fallos de aserción y cero omitidas. Con TEST_DB_DATABASE=fresapos_test faltó TEST_DB_HOST. El guardián detuvo 696 integraciones y CashCountPresentationTest necesitó consultar cash_reconciliations |
| composer analyse | Correcto, 478 archivos |
| composer lint | Formato pendiente en tests/Integration/SaleCorrectionsConcurrencyTest.php, tests/Integration/SaleCorrectionsTest.php y tests/Fixtures/Finance/corrections-worker.php. Sin cambios en ellos. Pint pasó en los PHP modificados |
| tests/Feature/AzureSchedulerTest.php | 4 pruebas, 18 aserciones. Proceso simulado, bloqueo ocupado, firma, caducidad, replay, mantenimiento y error |
| GroupedNumberExportsTest y ReportWorkspaceTest | 5 pruebas, 21 aserciones. PDF y XLSX reales, limpieza privada. Además GD codificó y decodificó WebP |
| tests/azure-infra.py y tests/azure-worker.mjs | 3 pruebas Python y verificaciones Node correctas. YAML, exclusiones, proxy, cookies, HTTPS, redirección, firma y error con fetch simulado |
| Bash y Nginx | bash -n correcto. nginx -t local con configuración envolvente temporal, parámetros FastCGI de Ubuntu y secreto ficticio |
| Paquete local | ZIP de 17 MB con identificación simulada, sin etiqueta. Tras extraer en otra ruta se validaron config:cache, route:cache, view:cache y schedule:list. En ensayo aislado /up y /login devolvieron 200, URL HTTPS y ambos discos y mantenimiento fuera del código |
| OpenAPI | scripts/export-api-routes.php y scripts/validate-openapi.py con dependencias fijadas. 74 operaciones, cero errores y avisos. Sin nuevas muestras de respuestas. Las 683 de referencia no se revalidaron |
| git diff --check | Correcto |

## Ensayo local de frecuencia para F1

El modo opcional `SCHEDULER_MODE=hourly` conserva la tarea horaria todos los días. En la simulación del Worker se generaron 48 llamadas firmadas al minuto 00 de 2880 eventos de sábado y domingo. Las tres pruebas de infraestructura también pasaron. No hubo solicitudes a Azure ni mediciones de CPU, ventas o concurrencia reales. El procedimiento de ensayo para uno y dos usuarios está en la guía. No se cambió la configuración remota.

## Pendientes

No hubo acceso a fresapos, traslado de datos, modificación de credenciales ni cambios en Azure, Cloudflare o GitHub. No se comparó el contenido de las 28 tablas. Las cifras de 1.6g.3 son antecedentes del propietario.

Antes de publicar, resolver la validación local en fresapos_test y el formato pendiente. Luego validar con autorización la instancia PHP 8.3, FPM, ODBC, certificado SQL, permisos de /home, bloqueo concurrente tras reinicio, Kudu en la ruta alternativa y disponibilidad de recuperación. Configurar OIDC y Worker, comprobar extremo a extremo sesiones, CSRF, Sanctum, imágenes y descargas. Medir arranques fríos y cuota de CPU en F1 antes de depender del Cron horario. Sin evidencia remota no se certifica el plan.
