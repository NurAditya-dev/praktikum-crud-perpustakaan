# Hasil pengujian CRUD

Pada 1 Desember 2026, 14 skenario pada Bagian 7 materi dijalankan melalui browser di setiap aplikasi. PHP Native, Python Flask, dan Node.js dengan Express masing-masing lulus 14 dari 14 skenario. Setiap tautan membuka tangkapan layar asli dari aplikasi yang diuji.

Ketiga versi menggunakan salinan terpisah dari data awal yang sama. Pengujian memeriksa isi tabel HTML, pesan validasi, opsi pada formulir serta nilai stok dan tanggal kembali langsung di MariaDB.

| No. | Langkah | Hasil teramati pada ketiga aplikasi | PHP | Flask | Express |
| ---: | --- | --- | --- | --- | --- |
| 1 | Buka katalog | Tujuh buku B001–B007 tampil. | [Lihat](tangkapan-layar/php/01-daftar-buku.png) | [Lihat](tangkapan-layar/flask/01-daftar-buku.png) | [Lihat](tangkapan-layar/js/01-daftar-buku.png) |
| 2 | Cari `munir` | Hanya B003 dan B007 karya Rinaldi Munir yang tampil. | [Lihat](tangkapan-layar/php/02-cari-munir.png) | [Lihat](tangkapan-layar/flask/02-cari-munir.png) | [Lihat](tangkapan-layar/js/02-cari-munir.png) |
| 3 | Tambahkan B008 | *Pemrograman Web Lanjut* tersimpan dengan stok 5. | [Lihat](tangkapan-layar/php/03-tambah-buku.png) | [Lihat](tangkapan-layar/flask/03-tambah-buku.png) | [Lihat](tangkapan-layar/js/03-tambah-buku.png) |
| 4 | Kirim ulang B008 | Form menampilkan pesan “ID buku sudah digunakan”. | [Lihat](tangkapan-layar/php/04-id-duplikat.png) | [Lihat](tangkapan-layar/flask/04-id-duplikat.png) | [Lihat](tangkapan-layar/js/04-id-duplikat.png) |
| 5 | Masukkan ID `X1` | Validasi menolak ID dan menampilkan contoh B008. | [Lihat](tangkapan-layar/php/05-id-tidak-valid.png) | [Lihat](tangkapan-layar/flask/05-id-tidak-valid.png) | [Lihat](tangkapan-layar/js/05-id-tidak-valid.png) |
| 6 | Edit B008 | ID hanya bisa dibaca. Setelah disimpan, stok menjadi 8. | [Lihat](tangkapan-layar/php/06-edit-stok.png) · [form](tangkapan-layar/php/06a-form-edit.png) | [Lihat](tangkapan-layar/flask/06-edit-stok.png) · [form](tangkapan-layar/flask/06a-form-edit.png) | [Lihat](tangkapan-layar/js/06-edit-stok.png) · [form](tangkapan-layar/js/06a-form-edit.png) |
| 7 | Hapus B008 | Buku terhapus dan katalog kembali berisi tujuh judul. | [Lihat](tangkapan-layar/php/07-hapus-buku.png) | [Lihat](tangkapan-layar/flask/07-hapus-buku.png) | [Lihat](tangkapan-layar/js/07-hapus-buku.png) |
| 8 | Coba hapus B001 | Aplikasi menolak penghapusan karena buku memiliki riwayat peminjaman. | [Lihat](tangkapan-layar/php/08-buku-dilindungi.png) | [Lihat](tangkapan-layar/flask/08-buku-dilindungi.png) | [Lihat](tangkapan-layar/js/08-buku-dilindungi.png) |
| 9 | Buka riwayat | Dua belas transaksi menampilkan nama anggota, judul, tanggal, dan status. | [Lihat](tangkapan-layar/php/09-riwayat-pinjam.png) | [Lihat](tangkapan-layar/flask/09-riwayat-pinjam.png) | [Lihat](tangkapan-layar/js/09-riwayat-pinjam.png) |
| 10 | Filter `dipinjam` | Tersisa empat transaksi aktif dengan ID 12, 9, 11, dan 8. | [Lihat](tangkapan-layar/php/10-filter-dipinjam.png) | [Lihat](tangkapan-layar/flask/10-filter-dipinjam.png) | [Lihat](tangkapan-layar/js/10-filter-dipinjam.png) |
| 11 | Pinjam B007 untuk A006 | Transaksi 13 mencatat Nadia Putri meminjam *Matematika Diskrit*. Stok turun dari 7 ke 6. | [Lihat](tangkapan-layar/php/11-catat-pinjam.png) · [stok](tangkapan-layar/php/11a-stok-enam.png) | [Lihat](tangkapan-layar/flask/11-catat-pinjam.png) · [stok](tangkapan-layar/flask/11a-stok-enam.png) | [Lihat](tangkapan-layar/js/11-catat-pinjam.png) · [stok](tangkapan-layar/js/11a-stok-enam.png) |
| 12 | Kembalikan transaksi 13 | Status menjadi Kembali, tanggal kembali terisi 1 Desember 2026, dan stok B007 kembali 7. | [Lihat](tangkapan-layar/php/12-pengembalian.png) · [stok](tangkapan-layar/php/12a-stok-tujuh.png) | [Lihat](tangkapan-layar/flask/12-pengembalian.png) · [stok](tangkapan-layar/flask/12a-stok-tujuh.png) | [Lihat](tangkapan-layar/js/12-pengembalian.png) · [stok](tangkapan-layar/js/12a-stok-tujuh.png) |
| 13 | Pinjam B006 dua kali | Transaksi 14 dan 15 tercatat. Stok 2 turun ke 0 dan B006 hilang dari pilihan buku. | [Lihat](tangkapan-layar/php/13-dua-pinjaman.png) · [stok](tangkapan-layar/php/13a-stok-nol.png) | [Lihat](tangkapan-layar/flask/13-dua-pinjaman.png) · [stok](tangkapan-layar/flask/13a-stok-nol.png) | [Lihat](tangkapan-layar/js/13-dua-pinjaman.png) · [stok](tangkapan-layar/js/13a-stok-nol.png) |
| 14 | Hapus transaksi 15 | Satu peminjaman aktif B006 terhapus. Stok tersedia naik dari 0 ke 1. | [Lihat](tangkapan-layar/php/14-hapus-pinjaman.png) · [stok](tangkapan-layar/php/14a-stok-satu.png) | [Lihat](tangkapan-layar/flask/14-hapus-pinjaman.png) · [stok](tangkapan-layar/flask/14a-stok-satu.png) | [Lihat](tangkapan-layar/js/14-hapus-pinjaman.png) · [stok](tangkapan-layar/js/14a-stok-satu.png) |

## Keadaan akhir di MariaDB

Setelah transaksi 15 dihapus, ketiga basis data uji masing-masing berisi **14 transaksi**, termasuk **5 peminjaman aktif**. Transaksi 13 sudah kembali. Transaksi 14 masih aktif. Katalog berisi tujuh buku.

| Buku | Stok awal | Stok akhir PHP | Stok akhir Flask | Stok akhir Express |
| --- | ---: | ---: | ---: | ---: |
| B006 · Kecerdasan Buatan | 2 | 1 | 1 | 1 |
| B007 · Matematika Diskrit | 7 | 7 | 7 | 7 |

```sql
SELECT id_buku, judul, stok
FROM buku
WHERE id_buku IN ('B006', 'B007')
ORDER BY id_buku;

SELECT id_pinjam, id_anggota, id_buku, tgl_pinjam, tgl_kembali, status
FROM peminjaman
ORDER BY id_pinjam DESC
LIMIT 5;
```
