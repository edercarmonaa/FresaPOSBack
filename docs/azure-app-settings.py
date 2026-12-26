import base64, getpass, json, secrets, subprocess, tempfile, warnings
warnings.simplefilter("error", getpass.GetPassWarning)

def az(*args):
    r = subprocess.run(["az", "webapp", *args, "-g", "fresapos", "-n", "fresapos",
                        "--only-show-errors", "-o", "json"], capture_output=True)
    if r.returncode:
        raise SystemExit("Error de Azure CLI en " + " ".join(args[:3]) + ". Revisar antes de repetir.")
    return json.loads(r.stdout) if r.stdout.strip() else None

def leer():
    return {v["name"]: v["value"] for v in az("config", "appsettings", "list")}

if az("show")["defaultHostName"] != "fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net":
    raise SystemExit("Destino incorrecto")

antes = leer()
datos = dict(line.split("=", 1) for line in """APP_NAME=FresaPOS
APP_ENV=production
APP_DEBUG=false
APP_URL=https://fresapos.karedit.com.mx
APP_LOCALE=es
APP_FALLBACK_LOCALE=en
APP_PORT=8080
LOG_CHANNEL=stack
LOG_STACK=stderr
LOG_LEVEL=info
DB_CONNECTION=sqlsrv
DB_HOST=fresapos.database.windows.net
DB_PORT=1433
DB_DATABASE=free-sql-db-0527496
DB_USERNAME=fresapos_app
DB_ENCRYPT=yes
DB_TRUST_SERVER_CERTIFICATE=no
SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
CACHE_STORE=file
QUEUE_CONNECTION=sync
MAIL_MAILER=log
LARAVEL_STORAGE_PATH=/home/fresapos/storage
FILESYSTEM_DISK=local
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
SCM_DO_BUILD_DURING_DEPLOYMENT=false
TMPDIR=/tmp/fresapos""".splitlines())

clave = getpass.getpass("Contraseña de fresapos_app: ")
if not clave or clave != getpass.getpass("Repite la contraseña: "):
    raise SystemExit("Contraseñas vacías o diferentes. Sin cambios.")
datos["DB_PASSWORD"] = clave
if "APP_KEY" in antes and not antes["APP_KEY"]:
    raise SystemExit("APP_KEY vacía. Revisar antes de continuar.")
datos["APP_KEY"] = antes.get("APP_KEY") or "base64:" + base64.b64encode(secrets.token_bytes(32)).decode()
conflictos = [k for k in datos if k in antes and antes[k] != datos[k]]
if conflictos:
    raise SystemExit("Sin cambios. Revisar: " + ", ".join(conflictos))
nuevos = {k:v for k,v in datos.items() if k not in antes}
if nuevos:
    with tempfile.NamedTemporaryFile("w", dir="/tmp", suffix=".json") as f:
        json.dump(nuevos, f)
        f.flush()
        az("config", "appsettings", "set", "--settings", "@"+f.name)
final = leer()
if any(final.get(k) != v for k,v in {**antes, **datos}.items()):
    raise SystemExit("Verificación incompleta. No repetir todavía.")
print(len(datos), "variables verificadas.", len(nuevos), "añadidas.")
