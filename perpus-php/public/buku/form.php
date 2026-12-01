<?php
require dirname(__DIR__, 2) . '/includes/init.php';
$id = $_GET['id'] ?? '';
$editing = $id !== '';
$book = array_fill_keys(['id_buku', 'judul', 'pengarang', 'penerbit', 'tahun_terbit', 'stok'], '');
$book['stok'] = 0;
if ($editing) {
    $book = query('SELECT * FROM buku WHERE id_buku=?', [$id])->fetch();
    if (!$book) {
        http_response_code(404);
        exit('Buku tidak ditemukan.');
    }
}

function validateBook(array $b): ?string {
    if (!preg_match('/^B[0-9]{3}$/D', $b['id_buku'])) return 'ID buku harus berformat Bxxx, contoh B008.';
    foreach (['judul' => 100, 'pengarang' => 50, 'penerbit' => 50] as $key => $limit) {
        if ($key !== 'penerbit' && $b[$key] === '') return ucfirst($key) . ' wajib diisi.';
        if (mb_strlen($b[$key]) > $limit) return ucfirst($key) . " maksimal $limit karakter.";
    }
    $year = $b['tahun_terbit'];
    if ($year !== '' && (!preg_match('/^[0-9]{4}$/D', $year) || $year < 1900 || $year > 2100))
        return 'Tahun terbit harus antara 1900 dan 2100.';
    if (!preg_match('/^[0-9]{1,10}$/D', $b['stok']) || (int) $b['stok'] > 2147483647)
        return 'Stok harus berupa bilangan bulat antara 0 dan 2147483647.';
    return null;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($book) as $key) $book[$key] = trim($_POST[$key] ?? '');
    if ($editing) $book['id_buku'] = $id;
    $error = validateBook($book);
    if (!$error) {
        $params = [$book['judul'], $book['pengarang'], $book['penerbit'] !== '' ? $book['penerbit'] : null,
            $book['tahun_terbit'] !== '' ? $book['tahun_terbit'] : null, $book['stok'], $book['id_buku']];
        try {
            if ($editing) {
                query('UPDATE buku SET judul=?,pengarang=?,penerbit=?,tahun_terbit=?,stok=? WHERE id_buku=?', $params);
            } else {
                query('INSERT INTO buku (judul,pengarang,penerbit,tahun_terbit,stok,id_buku) VALUES (?,?,?,?,?,?)', $params);
            }
            finish('/buku/', 'Buku berhasil disimpan.');
        } catch (PDOException $exc) {
            if ((int) $exc->errorInfo[1] !== 1062) throw $exc;
            $error = 'ID buku sudah digunakan.';
        }
    }
}
require dirname(__DIR__, 2) . '/views/form_buku.php';
