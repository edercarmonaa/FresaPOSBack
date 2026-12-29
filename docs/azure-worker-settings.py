"""Ejecutar en Cloud Shell con el bloque preparado por secretos-worker.py."""
import getpass
import hashlib
import json
import re
import subprocess
import tempfile
import warnings

warnings.simplefilter("error", getpass.GetPassWarning)
huellas = {}
nombres = ("ORIGIN_SECRET", "SCHEDULER_SECRET")


def azure(*args):
    r = subprocess.run(["az", "webapp", *args, "-g", "fresapos", "-n", "fresapos",
                        "--only-show-errors", "-o", "json"], capture_output=True)
    if r.returncode:
        raise SystemExit("Error de Azure en " + " ".join(args[:3]) + ". Verificar antes de repetir.")
    return json.loads(r.stdout) if r.stdout.strip() else None


def leer():
    return {v["name"]: v["value"] for v in azure("config", "appsettings", "list")}


if set(huellas) != set(nombres):
    raise SystemExit("Copia el comando desde la ventana de Ubuntu.")
if azure("show")["defaultHostName"] != "fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net":
    raise SystemExit("Destino inesperado.")
antes = leer()
if not antes.get("APP_KEY") or antes.get("DB_USERNAME") != "fresapos_app":
    raise SystemExit("Revisar los ajustes de producción.")
nuevos = {}
for nombre in nombres:
    valor = antes[nombre] if nombre in antes else getpass.getpass("Pega " + nombre + ": ")
    if (not re.fullmatch("[0-9a-f]{64}", valor or "") or
            hashlib.sha256(valor.encode()).hexdigest() != huellas[nombre]):
        raise SystemExit("Revisar " + nombre + ". Sin cambios. Conserva abierta la ventana de Ubuntu.")
    if nombre not in antes:
        nuevos[nombre] = valor
if len(set(huellas.values())) != 2:
    raise SystemExit("Los secretos deben ser distintos.")
if nuevos:
    with tempfile.NamedTemporaryFile("w", dir="/tmp", suffix=".json") as archivo:
        json.dump(nuevos, archivo)
        archivo.flush()
        azure("config", "appsettings", "set", "--settings", "@" + archivo.name)
final = leer()
if any(final.get(k) != v for k, v in {**antes, **nuevos}.items()):
    raise SystemExit("Verificación incompleta. No cierres la ventana de Ubuntu.")
print("Azure OK. Dos secretos verificados. Total de ajustes:", len(final))
