# Versiones del entorno

La versión de la aplicación se obtiene de VERSION. El requisito de PHP es 8.3.x. Composer resuelve los paquetes con la versión de plataforma declarada en composer.json. Usa `composer install` para reproducir composer.lock y `composer show --locked --direct` para consultar las versiones exactas.

Comprueba la plataforma efectiva con `php -v`, `php --ri pdo_sqlsrv`, `php --ri gd` y `composer check-platform-reqs`. El [registro de despliegue](entrega-1.7c.md) documenta los resultados locales y de Azure por separado.
