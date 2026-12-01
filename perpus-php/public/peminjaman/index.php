<?php
require dirname(__DIR__, 2) . '/includes/init.php';
$status = $_GET['status'] ?? '';
$sql = <<<'SQL'
SELECT p.id_pinjam, p.id_buku, a.nama, b.judul, p.tgl_pinjam,
       p.tgl_kembali, p.status,
       CASE WHEN p.status = 'dipinjam'
            THEN GREATEST(DATEDIFF(CURDATE(), p.tgl_pinjam) - 7, 0)
            ELSE 0 END AS hari_terlambat
FROM peminjaman AS p
JOIN anggota AS a ON a.id_anggota = p.id_anggota
JOIN buku AS b ON b.id_buku = p.id_buku
SQL;
$params = [];
if (in_array($status, ['dipinjam', 'kembali'], true)) {
    $sql .= ' WHERE p.status=?';
    $params[] = $status;
}
$loans = query($sql . ' ORDER BY p.tgl_pinjam DESC, p.id_pinjam DESC', $params)->fetchAll();
require dirname(__DIR__, 2) . '/views/peminjaman.php';
