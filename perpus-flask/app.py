import os
import secrets
from pathlib import Path

from flask import Flask, abort, redirect, request, session
from db import close_db
from routes.buku import buku
from routes.peminjaman import peminjaman

app = Flask(__name__, static_folder=str(Path(__file__).resolve().parents[1] / "assets"),
            static_url_path="/assets")
app.secret_key = os.getenv("SECRET_KEY") or secrets.token_hex(32)
app.teardown_appcontext(close_db)
app.register_blueprint(buku, url_prefix="/buku")
app.register_blueprint(peminjaman, url_prefix="/peminjaman")


@app.before_request
def protect_forms():
    if "csrf" not in session:
        session["csrf"] = secrets.token_urlsafe(32)
    if request.method == "POST" and request.form.get("csrf") != session["csrf"]:
        abort(400, "Formulir kedaluwarsa. Muat ulang halaman.")


@app.get("/")
def index():
    return redirect("/buku/")
