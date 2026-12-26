# Revisión integral responsive y accesibilidad · UI-09

Se reúnen 119 escenarios reproducibles: Inicio técnico, Auth, catálogo, motivos, caja, nueve reportes y sus errores, POS y sus cuatro paneles financieros. Se reutilizan referencias ficticias de las etapas aceptadas sin alterar sus evidencias. Los 16 escenarios del POS se regeneran desde la vista actual para verificar los destinos ARIA nuevos. Los estilos y scripts servidos son los actuales.

Correcciones aplicadas:

- Los títulos de Auth pueden partir palabras largas. Mi cuenta y Administración de sesiones ya no desbordan a 320 px con fuente raíz al 200 %.
- Los tres mensajes de error referenciados por los campos del POS tienen un destino vacío y oculto cuando no hay error. Los mensajes reales, la validación y las acciones permanecen iguales.
- Los botones compartidos cambian su fondo de tema de inmediato, evitando mezclar el texto nuevo con un fondo intermedio de la transición. Se conserva la configuración de movimiento reducido.

La hoja `public/css/ui/accessibility.css` se carga desde el layout compartido. No modifica tokens, autenticación, operaciones financieras, API, servicios, datos ni dependencias. La única prueba existente actualizada es PosPresentationTest, mediante [excepción autorizada](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-09/authorization.md); sus comprobaciones se conservan y se amplían.

La revisión DOM comprueba etiquetas, nombres de controles, destinos ARIA, duplicación de IDs, imágenes, encabezado principal, landmarks, geometría y pares de contraste de texto seleccionados automáticamente. Las casillas se miden por su etiqueta asociada, que es su área real de activación; las tablas pueden tener scroll dentro de su región accesible.

No es una certificación WCAG. Las referencias no tienen una sesión real ni hidratación Livewire, salvo Alpine en el POS. Los recorridos financieros completos, lectores de pantalla, dispositivos táctiles, zoom nativo y motores Firefox/Safari siguen pendientes. Los 403/419/500 genéricos del framework y las pantallas protegidas no representadas no se declaran revisados visualmente.

[Informe](entregas/UI-09.md) · [Reproducción y resultados](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-09/README.md) · [Estado](ESTADO.md).
