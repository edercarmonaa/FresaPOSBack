# Adaptación puntual de la prueba histórica de Auth

Estado: autorizado y aplicado el 9 de diciembre de 2026. Respuesta del usuario: «Sí, autorizar ese ajuste». La prueba existente cambia únicamente la importación y la comparación indicadas abajo.

Se propone modificar únicamente `tests/Feature/AuthPresentationTest.php`: añadir la importación de `AccountPresentationContract` y utilizarlo en la comparación antes/después de `test_forms_keep_the_legacy_security_contract`. Las pruebas de errores de login, tabla accesible, estado vacío, confirmaciones y credenciales permanecerán intactas. Tampoco se modificarán fixtures históricos ni el extractor privado existente.

La nueva navegación añade cuatro enlaces locales de presentación. El extractor nuevo acepta exclusivamente estas parejas de destino/texto: `#account-identity`/Mi cuenta, `#account-security`/Seguridad, `#account-terminal`/Terminal y `#account-sessions`/Sesiones. Cualquier otro enlace se compara normalmente. Se conserva la comparación de formularios, campos, tipos, métodos, endpoints, CSRF, atributos de validación y todos los atributos `wire:*`.

Además, se comparan textos de botones y filas de tabla. Las fechas presentadas mediante `time` se comparan con su valor original completo de `datetime`, sin perder UTC ni precisión. Las nuevas pruebas verifican también el texto visible UTC y los microsegundos. No se reducen casos ni aserciones para ocultar cambios funcionales.

Al ejecutar la adaptación se detectó que la referencia UI04 usa encabezados `thead/th` implícitos, mientras que las vistas actuales declaran `scope="col"`. El extractor nuevo normaliza únicamente ese caso equivalente; conserva los demás valores de `scope`, contenido, orden y columnas. La prueba histórica de accesibilidad permanece intacta y exige los seis encabezados explícitos actuales. La prueba autorizada pasó: 4 casos y 25 aserciones.

Las nuevas pruebas de `AccountCenterPresentationTest` abarcan variantes independientes de permisos de acceso administrativo, terminal y consulta de otros usuarios; tablas vacías, errores, estados y contenido extenso. Las pruebas SQL de seguridad conservan su código original.
