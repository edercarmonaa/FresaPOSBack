"""Asistente local de Ubuntu. Mantiene los valores en memoria durante la sesión."""
import fcntl
import hashlib
import json
import os
from pathlib import Path
import secrets


def comando(valores):
    huellas = {k: hashlib.sha256(v.encode()).hexdigest() for k, v in valores.items()}
    script = Path(__file__).with_name("azure-worker-settings.py").read_text()
    return "python3 <<'PY'\n" + script.replace("huellas = {}", "huellas = " + json.dumps(huellas)) + "PY"


def main():
    # Evitar un segundo par de valores si se vuelve a ejecutar el mismo archivo.
    instancia = open(__file__, "rb")
    try:
        fcntl.flock(instancia, fcntl.LOCK_EX | fcntl.LOCK_NB)
    except BlockingIOError:
        raise SystemExit("El asistente ya está abierto. Usa la ventana existente.")

    # La terminal de VS Code Snap hereda esquemas incompatibles con GTK de Ubuntu.
    if "/snap/code/" in os.environ.get("GTK_PATH", "") and os.environ.get("DISPLAY"):
        for name in ("GTK_PATH", "GSETTINGS_SCHEMA_DIR", "GTK_EXE_PREFIX",
                     "GIO_MODULE_DIR", "GDK_PIXBUF_MODULE_FILE"):
            os.environ.pop(name, None)
        os.environ["GDK_BACKEND"] = "x11"
        os.environ["XDG_DATA_DIRS"] = "/usr/local/share:/usr/share"

    import gi
    gi.require_version("Gtk", "3.0")
    gi.require_version("Gdk", "3.0")
    from gi.repository import Gdk, Gtk

    if not Gdk.Display.get_default():
        raise SystemExit("Ejecuta el asistente en el escritorio de Ubuntu.")
    valores = {k: secrets.token_hex(32) for k in ("ORIGIN_SECRET", "SCHEDULER_SECRET")}
    bloque = comando(valores)
    ventana = Gtk.Window(title="FresaPOS · Azure y Cloudflare")
    ventana.set_border_width(24)
    caja = Gtk.Box(orientation=Gtk.Orientation.VERTICAL, spacing=12)
    ventana.add(caja)
    caja.add(Gtk.Label(label="Conserva esta ventana abierta hasta verificar ambos servicios."))
    portapapeles = Gtk.Clipboard.get(Gdk.SELECTION_CLIPBOARD)
    estado = Gtk.Label(label="Los valores solo se generan para esta sesión.")

    def copiar(boton, texto):
        portapapeles.set_text(texto, -1)
        estado.set_text("Copiado · " + boton.get_label())

    for nombre, texto in [("1. Comando para Cloud Shell", bloque), *valores.items()]:
        boton = Gtk.Button(label=nombre)
        boton.connect("clicked", copiar, texto)
        caja.add(boton)
    limpiar = Gtk.Button(label="Limpiar portapapeles")

    def limpiar_copia(*args):
        portapapeles.clear()
        estado.set_text("Copia local retirada.")

    limpiar.connect("clicked", limpiar_copia)
    caja.add(limpiar)
    caja.add(estado)

    def cerrar(*args):
        aviso = Gtk.MessageDialog(transient_for=ventana, modal=True,
            message_type=Gtk.MessageType.WARNING, buttons=Gtk.ButtonsType.YES_NO,
            text="¿Cerrar y descartar los secretos de esta sesión?")
        aviso.format_secondary_text("Una ventana nueva generará valores distintos.")
        respuesta = aviso.run()
        aviso.destroy()
        if respuesta != Gtk.ResponseType.YES:
            return True
        limpiar_copia()
        return False

    ventana.connect("delete-event", cerrar)
    ventana.connect("destroy", Gtk.main_quit)
    ventana.show_all()
    Gtk.main()


if __name__ == "__main__":
    main()
