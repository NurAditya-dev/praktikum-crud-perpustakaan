# Praktikum CRUD Perpustakaan

Tiga implementasi Sistem Informasi Perpustakaan untuk mata kuliah Basis Data. Setiap aplikasi dapat dijalankan sendiri untuk mengelola katalog buku, mencatat peminjaman, dan memproses pengembalian.

| PHP Native | Python dengan Flask | JavaScript dengan Express |
| --- | --- | --- |
| [Kode PHP](perpus-php) | [Kode Python](perpus-flask) | [Kode JavaScript](perpus-js) |
| PHP menyusun halaman HTML dan mengakses MariaDB melalui PDO. | Flask menyusun halaman dengan Jinja dan mengakses MariaDB melalui PyMySQL. | Browser memperbarui tabel melalui `fetch`. Express menyajikan REST API dengan pool koneksi `mysql2`. |
| [![Katalog buku PHP](docs/tangkapan-layar/php/01-daftar-buku.png)](docs/tangkapan-layar/php/01-daftar-buku.png) | [![Riwayat peminjaman Flask](docs/tangkapan-layar/flask/10-filter-dipinjam.png)](docs/tangkapan-layar/flask/10-filter-dipinjam.png) | [![Form buku JavaScript](docs/tangkapan-layar/js/06a-form-edit.png)](docs/tangkapan-layar/js/06a-form-edit.png) |

**Hasil praktikum** — 14 skenario materi lulus pada masing-masing aplikasi. Laporan memuat 42 hasil pengujian dan 57 tangkapan layar, termasuk bukti stok sebelum dan sesudah pengembalian. [Buka laporan pengujian](docs/pengujian.md)

## Modul yang dipraktikkan

- **Buku.** Cari berdasarkan judul atau pengarang, tambahkan buku dengan ID berformat `Bxxx`, ubah data, dan hapus buku. ID tetap saat diedit. Basis data melindungi buku yang memiliki riwayat peminjaman.
- **Peminjaman.** Pilih anggota dan buku yang tersedia, catat peminjaman, kembalikan buku, atau hapus transaksi. Daftar riwayat menggabungkan tiga tabel dan dapat difilter berdasarkan status. Peminjaman aktif ditandai terlambat setelah tujuh hari.
- **Stok.** Pinjam mengurangi stok satu eksemplar. Pengembalian dan penghapusan transaksi aktif menambah satu eksemplar. Penghapusan transaksi yang sudah kembali mempertahankan stok. Setiap perubahan transaksi dan stok dijalankan dalam satu transaksi basis data dengan penguncian baris.

## Menyiapkan basis data

Jalankan MySQL atau MariaDB dengan dukungan InnoDB, kemudian impor [skrip basis data](database/db_perpustakaan.sql) sekali pada instalasi yang baru. Dari direktori utama repositori, buka klien SQL dengan akun yang memiliki izin membuat basis data.

```shell
mysql -u root -p
```

Di dalam klien SQL, jalankan perintah berikut. Jika memakai phpMyAdmin, gunakan menu **Import** dan pilih berkas SQL yang sama.

```sql
SOURCE database/db_perpustakaan.sql;
SELECT COUNT(*) FROM buku;
```

Skrip menyiapkan `db_perpustakaan` dengan 6 anggota, 7 buku dan 12 transaksi. Kolom `stok` menyatakan jumlah eksemplar yang masih tersedia di rak.

Ketiga aplikasi membaca variabel lingkungan `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASSWORD`. Nilai bawaan untuk praktikum lokal adalah `127.0.0.1`, `3306`, `db_perpustakaan`, `root`, dan kata sandi kosong. Jika akun berbeda, atur variabel pada **setiap terminal** sebelum menjalankan aplikasi. Contoh di PowerShell untuk akun yang sudah Anda buat:

```powershell
$env:DB_USER = 'perpus'
$env:DB_PASSWORD = Read-Host 'Kata sandi MariaDB'
```

## Menjalankan aplikasi

Mulai tiap blok di terminal terpisah dari direktori utama repositori. Direktori `assets/` menyimpan Bootstrap 5.3.3 dan CSS yang dipakai ketiga versi sehingga tampilan bisa dimuat secara lokal.

### PHP Native

Gunakan PHP 8.1+ dengan ekstensi `pdo_mysql` dan `mbstring`. Jika memakai XAMPP, gunakan `php.exe` dari direktori PHP XAMPP.

```shell
php -S 127.0.0.1:8000 -t perpus-php/public
```

Buka [aplikasi PHP](http://127.0.0.1:8000).

### Python dan Flask

Gunakan Python 3.10+. Perintah berikut untuk PowerShell di Windows.

```powershell
cd perpus-flask
py -m venv .venv
.\.venv\Scripts\python.exe -m pip install -r requirements.txt
.\.venv\Scripts\python.exe -m flask --app app run --port 5000
```

Pada Linux atau macOS, gunakan `python3 -m venv .venv` dan jalankan perintah berikutnya dengan `.venv/bin/python`. Buka [aplikasi Flask](http://127.0.0.1:5000).

### JavaScript dan Express

Gunakan Node.js 20+ dan npm.

```shell
cd perpus-js
npm ci
npm start
```

Buka [aplikasi JavaScript](http://127.0.0.1:3000). Contoh respons JSON pencarian dapat dilihat di [API buku dengan kata kunci munir](http://127.0.0.1:3000/api/buku?q=munir).

Ketiga versi secara bawaan memakai basis data yang sama. Untuk mengulang urutan pengujian dari awal pada setiap versi, impor data awal ke basis data praktikum terpisah dan sesuaikan `DB_NAME` pada masing-masing terminal.
