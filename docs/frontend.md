# Interfaz web

El layout principal está en `resources/views/layouts/app.blade.php`. La navegación depende de las rutas habilitadas, las políticas y los permisos del usuario. La raíz redirige a la cuenta autenticada y el acceso público comienza en /login.

Las vistas Blade de cada módulo están en su directorio resources/views. Los componentes compartidos están en resources/views/components/ui. Livewire se instala con Composer. Los estilos, scripts y fuentes locales están en public/css/ui, public/js/ui y public/fonts/ui. Conserva los avisos de licencia al actualizar Tailwind o Inter.

Consulta la [guía de mantenimiento](ui-ux/15-guia-mantenimiento.md). Para obtener prototipos y capturas de versiones pasadas, consulta el [archivo histórico](https://github.com/edercarmonaa/FresaPOSBack/tree/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux).
