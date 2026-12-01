<?php
function page(string $title, string $active): void { ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> · Perpustakaan</title>
  <link rel="stylesheet" href="/asset.php?file=bootstrap.min.css"><link rel="stylesheet" href="/asset.php?file=style.css">
</head>
<body>
<header><div class="shell bar">
  <a class="brand" href="/buku/"><span class="mark" aria-hidden="true"></span>Perpustakaan</a>
  <nav aria-label="Navigasi utama"><a href="/buku/" <?= $active === 'buku' ? 'aria-current="page"' : '' ?>>Buku</a><a href="/peminjaman/" <?= $active === 'peminjaman' ? 'aria-current="page"' : '' ?>>Peminjaman</a></nav>
  <span class="stack">PHP Native</span>
</div></header>
<main class="shell">
<?php if (isset($_SESSION['flash'])): [$type, $message] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert alert-<?= e($type) ?>" role="status"><?= e($message) ?></div>
<?php endif; ?>
<?php }
function endPage(): void { ?>
</main>

</body>
</html>
<?php }
