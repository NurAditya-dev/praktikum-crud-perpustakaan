import re

from flask import Blueprint, abort, flash, redirect, render_template, request
from pymysql.err import IntegrityError

from db import execute, rows

buku = Blueprint("buku", __name__)
FIELDS = ("id_buku", "judul", "pengarang", "penerbit", "tahun_terbit", "stok")


def validate(book):
    if not re.fullmatch(r"B[0-9]{3}", book["id_buku"]):
        return "ID buku harus berformat Bxxx, contoh B008."
    for key, limit in (("judul", 100), ("pengarang", 50), ("penerbit", 50)):
        if key != "penerbit" and not book[key]:
            return f"{key.capitalize()} wajib diisi."
        if len(book[key]) > limit:
            return f"{key.capitalize()} maksimal {limit} karakter."
    year = book["tahun_terbit"]
    if year and not (re.fullmatch(r"[0-9]{4}", year) and 1900 <= int(year) <= 2100):
        return "Tahun terbit harus antara 1900 dan 2100."
    if not re.fullmatch(r"[0-9]{1,10}", book["stok"]) or int(book["stok"]) > 2147483647:
        return "Stok harus berupa bilangan bulat antara 0 dan 2147483647."


@buku.get("/")
def index():
    q = request.args.get("q", "").strip()
    books = rows("SELECT * FROM buku WHERE judul LIKE %s OR pengarang LIKE %s ORDER BY id_buku",
                 (f"%{q}%", f"%{q}%"))
    return render_template("buku.html", books=books, q=q)


@buku.route("/tambah", methods=["GET", "POST"])
@buku.route("/<book_id>/edit", methods=["GET", "POST"])
def form(book_id=None):
    book = dict.fromkeys(FIELDS, "")
    book["stok"] = 0
    if book_id:
        existing = rows("SELECT * FROM buku WHERE id_buku=%s", (book_id,))
        if not existing:
            abort(404)
        book = existing[0]
    error = None
    if request.method == "POST":
        book = {key: request.form.get(key, "").strip() for key in FIELDS}
        if book_id:
            book["id_buku"] = book_id
        error = validate(book)
        if not error:
            data = (book["judul"], book["pengarang"], book["penerbit"] or None,
                    book["tahun_terbit"] or None, book["stok"], book["id_buku"])
            try:
                if book_id:
                    execute("UPDATE buku SET judul=%s,pengarang=%s,penerbit=%s,"
                            "tahun_terbit=%s,stok=%s WHERE id_buku=%s", data)
                else:
                    execute("INSERT INTO buku (judul,pengarang,penerbit,tahun_terbit,stok,id_buku) "
                            "VALUES (%s,%s,%s,%s,%s,%s)", data)
                flash("Buku berhasil disimpan.", "success")
                return redirect("/buku/", code=303)
            except IntegrityError as exc:
                if exc.args[0] != 1062:
                    raise
                error = "ID buku sudah digunakan."
    return render_template("form_buku.html", book=book, editing=bool(book_id), error=error)


@buku.post("/<book_id>/hapus")
def delete(book_id):
    try:
        if not execute("DELETE FROM buku WHERE id_buku=%s", (book_id,)):
            abort(404)
        flash("Buku berhasil dihapus.", "success")
    except IntegrityError as exc:
        if exc.args[0] != 1451:
            raise
        flash("Buku memiliki riwayat peminjaman dan tidak dapat dihapus.", "danger")
    return redirect("/buku/", code=303)
