#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
python=python3
if [[ -x .tools/openapi/bin/python ]]; then
    python=.tools/openapi/bin/python
fi
if ! "$python" -c 'import openapi_spec_validator, openapi_schema_validator, yaml' 2>/dev/null; then
    echo 'Faltan dependencias de Python. Consulta docs/validacion-local.md.' >&2
    exit 1
fi
mkdir -p .tools
routes=$(mktemp .tools/openapi-routes.XXXXXXXX)
trap 'rm -f -- "$routes"' EXIT
php scripts/export-api-routes.php > "$routes"
"$python" scripts/validate-openapi.py docs/openapi.yaml --routes "$routes" \
    --report .tools/openapi-report.json "$@"
