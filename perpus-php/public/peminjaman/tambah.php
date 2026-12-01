<?php
require dirname(__DIR__, 2) . '/includes/init.php';
$data = ['id_anggota' => '', 'id_buku' => '', 'tgl_pinjam' => date('Y-m-d')];
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($data) as $key) $data[$key] = trim($_POST[$key] ?? '');
    try {
        $day = DateTimeImmutable::createFromFormat('!Y-m-d', $data['tgl_pinjam']);
        if (!$day || $day->format('Y-m-d') !== $data['tgl_pinjam'] ||
            $data['tgl_pinjam'] < '1000-01-01' || $day > new DateTimeImmutable('today')) {
            throw new DomainException('Tanggal pinjam harus valid dan tidak melewati hari ini.');
        }
        atomic(function () use ($data) {
            $book = query('SELECT stok FROM buku WHERE id_buku=? FOR UPDATE', [$data['id_buku']])->fetch();
            if (!$book || $book['stok'] < 1) throw new DomainException('Buku tidak tersedia atau stok habis.');
            query('INSERT INTO peminjaman (id_anggota,id_buku,tgl_pinjam) VALUES (?,?,?)',
                [$data['id_anggota'], $data['id_buku'], $data['tgl_pinjam']]);
            query('UPDATE buku SET stok=stok-1 WHERE id_buku=?', [$data['id_buku']]);
        });
        finish('/peminjaman/', 'Peminjaman berhasil dicatat.');
    } catch (DomainException $exc) {
        $error = $exc->getMessage();
    } catch (PDOException $exc) {
        if ((int) $exc->errorInfo[1] !== 1452) throw $exc;
        $error = 'Anggota atau buku tidak ditemukan.';
    }
}
$members = query('SELECT id_anggota,nama FROM anggota ORDER BY id_anggota')->fetchAll();
$books = query('SELECT id_buku,judul,stok FROM buku WHERE stok>0 ORDER BY id_buku')->fetchAll();
require dirname(__DIR__, 2) . '/views/form_pinjam.php';
