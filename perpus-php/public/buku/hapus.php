<?php
require dirname(__DIR__, 2) . '/includes/init.php';
requirePost();
try {
    $n = query('DELETE FROM buku WHERE id_buku=?', [$_POST['id'] ?? ''])->rowCount();
    if (!$n) finish('/buku/', 'Buku tidak ditemukan.', 'danger');
    finish('/buku/', 'Buku berhasil dihapus.');
} catch (PDOException $exc) {
    if ((int) $exc->errorInfo[1] !== 1451) throw $exc;
    finish('/buku/', 'Buku memiliki riwayat peminjaman dan tidak dapat dihapus.', 'danger');
}
