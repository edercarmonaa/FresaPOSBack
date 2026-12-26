# Excepción puntual de pruebas para la nueva raíz

Estado: **autorizado y aplicado** el 9 de diciembre de 2026. Respuesta del usuario: «Sí, autorizar esos cinco ajustes». Se aplicó exactamente [test-proposal.patch](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/login-redesign/test-proposal.patch), previamente validado con `git apply --check`. Cada archivo cambia únicamente la llamada de entrada y añade la comprobación de redirección; los demás métodos y aserciones permanecen intactos.

El encargo actual autoriza expresamente cambiar la raíz de una vista 200 a redirección temporal. Cinco pruebas históricas fijan el contrato anterior. La pauta conservada de las entregas anteriores es solicitar excepciones puntuales antes de adaptar pruebas existentes. La instrucción original de modernización, línea 1042 del adjunto, dice: «No eliminar, omitir, debilitar ni modificar pruebas existentes para conseguir resultados favorables». Esta propuesta cambia el contrato de entrada expresamente solicitado, manteniendo y ampliando comprobaciones; no reduce aserciones ni deshabilita pruebas.

## Alcance exacto

Únicamente estos archivos en `tests/Feature`:

1. `BootstrapTest.php`: comprobar redirección de `/`; continuar todas las comprobaciones de recursos locales, Livewire y proveedores con la respuesta de `/login`.
2. `DesignSystemRenderingTest.php`: comprobar redirección de `/`; mantener todos los recursos del Design System sobre `/login`.
3. `LayoutNavigationTest.php`: comprobar redirección de `/`; mantener controles de preferencias, salto al contenido y Livewire sobre `/login`.
4. `ApiConventionsTest.php`: comprobar redirección de `/`; mantener HTML/web/Livewire, CSRF y ausencia de encabezado de API sobre `/login`. Los casos de error y JSON no cambian.
5. `AdminComponentsTest.php`: comprobar redirección de `/`; mantener la ausencia de assets administrativos en la entrada pública `/login`.

Cada archivo añade la aserción de redirección y desplaza las comprobaciones de documento 200 a la nueva entrada pública. No se cambian los demás métodos, permisos, fixtures, recursos ni controles de seguridad.

## Validación de la propuesta

Se prepararon copias aisladas bajo `.tools/login-test-proposal`, sin escribir los originales, y se ejecutó:

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit .tools/login-test-proposal
```

Resultado real: **60 pruebas, 455 aserciones, aprobado**. La regresión de originales terminó con 1,294 pruebas, 8,500 aserciones y exactamente cinco fallos: 200 esperado frente a 302 recibido en esas entradas. Ningún otro fallo. Después de la autorización se ejecutaron de nuevo Feature + Architecture (**1,294 pruebas / 8,554 aserciones aprobadas**), Pint (aprobado) y Larastan (sin errores). Véase [resultados-pruebas.md](resultados-pruebas.md).
