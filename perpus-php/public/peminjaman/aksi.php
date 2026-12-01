<?php
require dirname(__DIR__, 2) . '/includes/init.php';
requirePost();
$id = $_POST['id'] ?? '';
$action = $_POST['aksi'] ?? '';
if (!in_array($action, ['kembali', 'hapus'], true)) {
    http_response_code(400);
    exit('Aksi tidak valid.');
}
try {
    atomic(function () use ($id, $action) {
        $loan = query('SELECT id_buku,status FROM peminjaman WHERE id_pinjam=? FOR UPDATE', [$id])->fetch();
        if (!$loan) throw new DomainException('Transaksi tidak ditemukan.');
        if ($action === 'kembali') {
            if ($loan['status'] !== 'dipinjam') throw new DomainException('Buku sudah dikembalikan.');
            query("UPDATE peminjaman SET status='kembali',tgl_kembali=CURDATE() WHERE id_pinjam=?", [$id]);
        } else {
            query('DELETE FROM peminjaman WHERE id_pinjam=?', [$id]);
        }
        if ($loan['status'] === 'dipinjam') query('UPDATE buku SET stok=stok+1 WHERE id_buku=?', [$loan['id_buku']]);
    });
    finish('/peminjaman/', $action === 'kembali' ? 'Buku berhasil dikembalikan.' : 'Transaksi berhasil dihapus.');
} catch (DomainException $exc) {
    finish('/peminjaman/', $exc->getMessage(), 'danger');
}
