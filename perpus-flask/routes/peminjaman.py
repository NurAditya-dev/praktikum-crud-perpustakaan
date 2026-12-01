import re
from datetime import date

from flask import Blueprint, abort, flash, redirect, render_template, request
from pymysql.err import IntegrityError

from db import execute, rows, transaction

peminjaman = Blueprint("peminjaman", __name__)
HISTORY = """SELECT p.id_pinjam, p.id_buku, a.nama, b.judul, p.tgl_pinjam,
       p.tgl_kembali, p.status,
       CASE WHEN p.status = 'dipinjam'
            THEN GREATEST(DATEDIFF(CURDATE(), p.tgl_pinjam) - 7, 0)
            ELSE 0 END AS hari_terlambat
FROM peminjaman AS p
JOIN anggota AS a ON a.id_anggota = p.id_anggota
JOIN buku AS b ON b.id_buku = p.id_buku"""


@peminjaman.get("/")
def index():
    status = request.args.get("status", "")
    params = ()
    sql = HISTORY
    if status in ("dipinjam", "kembali"):
        sql += " WHERE p.status=%s"
        params = (status,)
    loans = rows(sql + " ORDER BY p.tgl_pinjam DESC, p.id_pinjam DESC", params)
    return render_template("peminjaman.html", loans=loans, status=status)


@peminjaman.route("/tambah", methods=["GET", "POST"])
def form():
    data = {"id_anggota": "", "id_buku": "", "tgl_pinjam": date.today().isoformat()}
    error = None
    if request.method == "POST":
        data = {key: request.form.get(key, "").strip() for key in data}
        try:
            if not re.fullmatch(r"[0-9]{4}-[0-9]{2}-[0-9]{2}", data["tgl_pinjam"]):
                raise ValueError("Tanggal pinjam tidak valid.")
            try:
                day = date.fromisoformat(data["tgl_pinjam"])
            except ValueError:
                raise ValueError("Tanggal pinjam tidak valid.") from None
            if day.year < 1000 or day > date.today():
                raise ValueError("Tanggal pinjam harus valid dan tidak melewati hari ini.")
            with transaction():
                book = rows("SELECT stok FROM buku WHERE id_buku=%s FOR UPDATE", (data["id_buku"],))
                if not book or book[0]["stok"] < 1:
                    raise ValueError("Buku tidak tersedia atau stok habis.")
                execute("INSERT INTO peminjaman (id_anggota,id_buku,tgl_pinjam) VALUES (%s,%s,%s)",
                        (data["id_anggota"], data["id_buku"], day))
                execute("UPDATE buku SET stok=stok-1 WHERE id_buku=%s", (data["id_buku"],))
            flash("Peminjaman berhasil dicatat.", "success")
            return redirect("/peminjaman/", code=303)
        except ValueError as exc:
            error = str(exc)
        except IntegrityError as exc:
            if exc.args[0] != 1452:
                raise
            error = "Anggota atau buku tidak ditemukan."
    members = rows("SELECT id_anggota,nama FROM anggota ORDER BY id_anggota")
    books = rows("SELECT id_buku,judul,stok FROM buku WHERE stok>0 ORDER BY id_buku")
    return render_template("form_pinjam.html", members=members, books=books, data=data, error=error)


@peminjaman.post("/<int:loan_id>/<action>")
def change(loan_id, action):
    if action not in ("kembali", "hapus"):
        abort(404)
    try:
        with transaction():
            found = rows("SELECT id_buku,status FROM peminjaman WHERE id_pinjam=%s FOR UPDATE",
                         (loan_id,))
            if not found:
                raise ValueError("Transaksi tidak ditemukan.")
            loan = found[0]
            if action == "kembali":
                if loan["status"] != "dipinjam":
                    raise ValueError("Buku sudah dikembalikan.")
                execute("UPDATE peminjaman SET status='kembali',tgl_kembali=CURDATE() "
                        "WHERE id_pinjam=%s", (loan_id,))
            else:
                execute("DELETE FROM peminjaman WHERE id_pinjam=%s", (loan_id,))
            if loan["status"] == "dipinjam":
                execute("UPDATE buku SET stok=stok+1 WHERE id_buku=%s", (loan["id_buku"],))
        flash("Buku berhasil dikembalikan." if action == "kembali" else "Transaksi berhasil dihapus.",
              "success")
    except ValueError as exc:
        flash(str(exc), "danger")
    return redirect("/peminjaman/", code=303)
