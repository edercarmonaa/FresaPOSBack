# FresaPOSBack

Versión desplegada en Azure **[v1.0.1](https://github.com/edercarmonaa/FresaPOSBack/tree/v1.0.1)**. Aplicación web y API REST para ventas de mostrador y mesas, caja, catálogo, tickets, reportes, usuarios y auditoría. El despliegue inicial está cerrado. Sigue pendiente la [aceptación operativa de la etapa 1.7c](docs/entrega-1.7c.md).

## Desarrollo en Ubuntu

Se requiere PHP 8.3, Composer 2, ODBC Driver 18, SQL Server y las extensiones de [desarrollo](docs/entorno-desarrollo.md). Ejecuta los comandos en la raíz del repositorio. Si ya tienes el entorno privado de este equipo, actívalo en cada terminal con `source .tools/linux-php83/activate`.

```bash
composer install
cp -n .env.example .env
```

Configura las credenciales SQL locales en `.env`. Genera la clave con `php artisan key:generate` solo si APP_KEY está vacía. Prepara la base local según la [guía](docs/entorno-desarrollo.md).

```bash
php artisan serve --host=127.0.0.1 --port=8080
```

Abre [Iniciar sesión](http://127.0.0.1:8080/login). La raíz redirige a la cuenta del usuario. Las pantallas disponibles dependen de sus permisos.

## Guías

- [Publicar, actualizar y recuperar FresaPOS en Azure](docs/despliegue-azure.md) · [Preparación inicial de los servicios](docs/preparacion-azure.md) · [Primera instalación de SQL](docs/primera-instalacion-sql.md).
- [Lista de comprobación del primer fin de semana](docs/entrega-1.7c.md#primer-fin-de-semana-de-operación).
- [Validación local y OpenAPI](docs/validacion-local.md) y [base exclusiva de pruebas](docs/entorno-pruebas.md).
- [Arquitectura](docs/arquitectura.md), [módulos](docs/modulos.md), [interfaz](docs/frontend.md) y [permisos](docs/seguridad-permisos.md).
- [API](docs/api.md) y [contrato OpenAPI 3.1](docs/openapi.yaml).
- [SQL Server y Azure SQL](docs/base-datos-azure.md) y [seguridad](SECURITY.md).
- [Historial de entregas](CHANGELOG.md) y [aceptación local 1.7b](docs/entrega-1.7b.md).

Los informes históricos describen el entorno de cada entrega. Las capturas, prototipos y salidas de QA anteriores se conservan en el [árbol histórico de Git](https://github.com/edercarmonaa/FresaPOSBack/tree/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs). Para recuperar un archivo sin cambiar la rama, usa `git show 05502a26:ruta/del/archivo > /tmp/copia`.
