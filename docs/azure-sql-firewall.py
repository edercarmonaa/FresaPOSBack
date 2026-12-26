import json, subprocess, tempfile
from ipaddress import IPv4Address

def az(*args):
    out = subprocess.check_output(["az", *args, "-g", "fresapos", "-o", "json", "--only-show-errors"])
    return json.loads(out) if out.strip() else None

app = az("webapp", "show", "-n", "fresapos")
if app["defaultHostName"] != "fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net":
    raise SystemExit("Destino inesperado")
bases = az("sql", "db", "list", "-s", "fresapos")
if {b["name"] for b in bases} - {"master"} != {"free-sql-db-0527496"}:
    raise SystemExit("Revisar las bases del servidor")

ips = {str(IPv4Address(x.strip())) for x in app["outboundIpAddresses"].split(",")}
if len(ips) != 7 or "0.0.0.0" in ips:
    raise SystemExit("Revisar salidas de App Service")
esperadas = {"fresapos-web-"+ip.replace(".", "-"): (ip, ip) for ip in ips}

def reglas():
    rows = az("sql", "server", "firewall-rule", "list", "-s", "fresapos")
    return {r["name"]: (r["startIpAddress"], r["endIpAddress"]) for r in rows}

antes = reglas()
if antes == esperadas:
    raise SystemExit("Las siete reglas ya están solas. Sin cambios.")
extra = set(antes) - set(esperadas)
if len(extra) != 1 or not esperadas.items() <= antes.items():
    raise SystemExit("Inventario distinto. Sin cambios.")
nombre = extra.pop()
if antes[nombre] != ("0.0.0.0", "0.0.0.0"):
    raise SystemExit("La regla adicional no es la general. Sin cambios.")

with tempfile.NamedTemporaryFile("w", dir=".", prefix="respaldo-sql-", suffix=".json", delete=False) as f:
    json.dump({nombre: antes[nombre]}, f)
print("Respaldo:", f.name, flush=True)
if reglas() != antes:
    raise SystemExit("El inventario cambió. Sin cambios.")
az("sql", "server", "firewall-rule", "delete", "-s", "fresapos", "--name", nombre)
if reglas() != esperadas:
    raise SystemExit("Revisar el inventario posterior. No repetir.")
print("Regla general retirada. Siete reglas individuales verificadas.")
