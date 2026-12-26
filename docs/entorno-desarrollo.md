# Desarrollo en Ubuntu

Usa PHP CLI 8.3.x, Composer 2, SQL Server local por TCP y Microsoft ODBC Driver 18. Habilita sqlsrv, pdo_sqlsrv, GD con JPEG, PNG y WebP, EXIF, ZIP, mbstring, DOM, XMLReader, XMLWriter y fileinfo. Las credenciales SQL son privadas. El entorno portátil de este equipo es opcional y está excluido de Git.

```bash
if test -f .tools/linux-php83/activate; then source .tools/linux-php83/activate; fi
php -v
php -m
php --ri gd
odbcinst -q -d
composer install
composer check-platform-reqs
cp -n .env.example .env
```

Edita `.env` con la cuenta SQL de desarrollo. Confirma APP_ENV=local, DB_HOST=127.0.0.1, DB_PORT=1433 y DB_DATABASE=fresapos. Genera la clave una sola vez con `php artisan key:generate` si APP_KEY está vacía. No copies las credenciales de Azure.

## Primera instalación local

Si la base aún no existe y tu cuenta está autorizada para crearla, ejecuta `php scripts/init-local-db.php`. Si la cuenta carece de ese permiso, provisiona la base con el administrador local. Antes de migrar, confirma la conexión y revisa los cambios sobre la base de desarrollo.

```bash
php artisan db:show --database=sqlsrv
php artisan migrate:status
```

En una base nueva sin tabla de migraciones, Artisan puede indicar que aún falta esa tabla. Ejecuta `php artisan migrate` solo en el destino local previsto. Sigue [seguridad y permisos](seguridad-permisos.md) para la primera cuenta. No uses migrate:fresh sobre una base con datos.

Para las imágenes locales usa `php artisan storage:link` si public/storage aún no existe. En Azure se usa el alias restringido de Nginx. Inicia el servidor con `php artisan serve --host=127.0.0.1 --port=8080`.

Consulta la [validación local](validacion-local.md) antes de ejecutar la suite.
