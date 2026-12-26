# SQL Server en Ubuntu y Azure SQL

La conexión sqlsrv utiliza PDO_SQLSRV y ODBC Driver 18. El conector establece DATEFORMAT ymd al abrir cada conexión para interpretar las fechas de Laravel sin depender del idioma del servidor.

| Entorno | Destino | Credenciales | Cifrado y certificado |
|---|---|---|---|
| Desarrollo | 127.0.0.1, puerto 1433, fresapos | DB_USERNAME y DB_PASSWORD en .env | DB_ENCRYPT=yes. Aceptar el certificado local solo en el equipo de desarrollo |
| Pruebas | 127.0.0.1, puerto 1433, fresapos_test | TEST_DB_* en .env.testing | Independiente de la conexión normal |
| Azure | Nombre DNS completo del servidor, puerto 1433 | Usuario dedicado en App Service | DB_ENCRYPT=yes y DB_TRUST_SERVER_CERTIFICATE=no |

La aplicación usa permisos de datos sobre dbo. Las migraciones requieren una identidad separada. Antes de publicarlas comprueba el destino, las copias y el cierre de tráfico según la [guía de Azure](despliegue-azure.md). Para preparar la base de [desarrollo](entorno-desarrollo.md) o de [pruebas](entorno-pruebas.md), usa exclusivamente la guía correspondiente.
