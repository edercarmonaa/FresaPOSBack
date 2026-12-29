import json, subprocess, tempfile, time

def az(*args):
    out = subprocess.check_output(["az", *args, "--only-show-errors", "-o", "json"])
    return json.loads(out)

nombre = "FresaPOS-GitHub-Deploy"
rol = "de139f84-1756-47ae-9be6-808fbbe84772"
sitio = az("webapp", "show", "-g", "fresapos", "-n", "fresapos")
if sitio["defaultHostName"] != "fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net":
    raise SystemExit("Destino inesperado")
for tipo in ("app", "sp"):
    if az("ad", tipo, "list", "--display-name", nombre):
        raise SystemExit("Identidad existente. Revisar antes de continuar.")

app = az("ad", "app", "create", "--display-name", nombre,
         "--sign-in-audience", "AzureADMyOrg")
print("Aplicación registrada", flush=True)
time.sleep(5)
sp = az("ad", "sp", "create", "--id", app["appId"])
if sp["appId"] != app["appId"]:
    raise SystemExit("Identidad inesperada")

cred = {
    "name": "fresapos-production",
    "issuer": "https://token.actions.githubusercontent.com",
    "subject": "repo:edercarmonaa@88989551/FresaPOSBack@1454490135:environment:production",
    "audiences": ["api://AzureADTokenExchange"]
}
fed = ["ad", "app", "federated-credential"]
with tempfile.NamedTemporaryFile("w", suffix=".json") as f:
    json.dump(cred, f)
    f.flush()
    az(*fed, "create", "--id", app["id"], "--parameters", f.name)

lista = az(*fed, "list", "--id", app["id"])
if len(lista) != 1 or any(lista[0].get(k) != v for k,v in cred.items()):
    raise SystemExit("Revisar federación antes de asignar el rol")
print("Federación production verificada", flush=True)

r = az("role", "assignment", "create", "--role", rol,
       "--assignee-object-id", sp["id"], "--assignee-principal-type",
       "ServicePrincipal", "--scope", sitio["id"])
if (r["scope"].lower() != sitio["id"].lower() or r["principalId"] != sp["id"]
        or r["roleDefinitionId"].split("/")[-1] != rol):
    raise SystemExit("Revisar asignación")
print("Website Contributor verificado en fresapos")
