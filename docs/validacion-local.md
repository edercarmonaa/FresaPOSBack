# Validación local en Ubuntu

Activa [PHP y Composer](entorno-desarrollo.md) y prepara la [base de pruebas](entorno-pruebas.md) antes de la integración. No lances dos suites contra la misma base.

```bash
composer validate --strict
composer check-platform-reqs
composer lint
composer analyse
COMPOSER_PROCESS_TIMEOUT=0 composer test
```

## OpenAPI 3.1

Usa Python 3.12 con el paquete python3-venv. Desde la raíz, prepara una vez el entorno privado.

```bash
python3 -m venv .tools/openapi
.tools/openapi/bin/python -m pip install -r scripts/requirements-openapi.txt
composer openapi
```

El comando exporta las rutas registradas de Laravel y valida docs/openapi.yaml. El informe se escribe en `.tools/openapi-report.json`. Para contrastar respuestas reales añade `composer openapi -- --responses ruta/privada/muestras.json`. No publiques los datos de prueba. El validador usa primero el intérprete de .tools/openapi y, si falta, python3 del PATH.

## Infraestructura

Ejecuta `python3 -B tests/azure-infra.py` con PyYAML disponible. La [entrega 1.7c](entrega-1.7c.md) separa los ensayos locales de los resultados obtenidos en Azure.
