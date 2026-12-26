# Cobro y paneles financieros del POS · UI-08B

La ruta existente `/pos` añade `public/css/ui/pos-finance.css` después de la hoja de UI-08A. Las vistas de cobro, operaciones con motivo, descuentos y correcciones reciben únicamente la clase raíz `ui-finance-panel`. Sus condiciones, acciones, formularios, límites y textos permanecen iguales.

Los alias `--ui-finance-*` se resuelven en la página temática, antes del contenedor heredado claro, y se aplican dentro de los paneles. Así se reutiliza la paleta del Design System sin duplicarla ni modificar tokens, layout o CSS sellados. El resto del contenedor heredado conserva su estilo; las plantillas de tickets y comprobantes no cambian.

Se uniforman campos, confirmaciones, controles de 44 px, foco, advertencias e importes. Las cifras largas se distribuyen en la columna disponible, sin elipsis ni cálculos nuevos. Los estados deshabilitados y las solicitudes ya enviadas siguen perteneciendo a Livewire y al servidor: CSS no autoriza operaciones ni crea confirmaciones.

Las pruebas de presentación comparan 48 escenarios de las cuatro vistas y una prueba verifica las fuentes completas: solo cambian las clases raíz y la carga de CSS. Las referencias de reapertura sustituyen la consulta de lectura del contrato por un DTO ficticio, sin SQL. La regresión de integración usa los servicios y componentes reales en `fresapos_test` con su salvaguarda.

[Informe](entregas/UI-08B.md) · [QA](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-08b/README.md) · [Estado](ESTADO.md).
