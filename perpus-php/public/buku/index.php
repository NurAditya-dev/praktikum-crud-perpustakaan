<?php
require dirname(__DIR__, 2) . '/includes/init.php';
$q = trim($_GET['q'] ?? '');
$books = query('SELECT * FROM buku WHERE judul LIKE ? OR pengarang LIKE ? ORDER BY id_buku',
    ["%$q%", "%$q%"])->fetchAll();
require dirname(__DIR__, 2) . '/views/buku.php';
