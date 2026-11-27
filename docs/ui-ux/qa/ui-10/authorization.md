# Excepción autorizada para UI-10

El responsable respondió **«Sí, autorizar solo esa prueba»** a la propuesta de modificar únicamente la expectativa del compilador CDN en `tests/Feature/BootstrapTest.php` para comprobar el CSS local, conservando las verificaciones de Livewire, módulos y `/up`.

La excepción se solicitó porque el encargo original prohíbe modificar pruebas existentes. Su alcance es esta prueba y este cambio de recurso; no autoriza otras modificaciones de pruebas.

Propuesta revisable: [CSS local](local-css-proposal.md). La aplicación de la sustitución sigue condicionada a la validación visual y funcional de UI-10.
