<?php page('Data Buku', 'buku'); ?>
<div class="heading"><h1>Data Buku</h1>
  <a class="btn btn-success" href="/buku/form.php">+ Tambah Buku</a>
</div>
<section class="panel" aria-label="Katalog buku">
  <form class="search" method="get" id="search"><input type="search" name="q" aria-label="Cari judul atau pengarang" placeholder="Cari judul atau pengarang" value="<?= e($q) ?>"><button class="btn btn-outline-primary">Cari</button></form>
  <div class="scroll"><table aria-label="Daftar buku">
  <thead><tr><th scope="col">ID</th><th scope="col">Judul</th><th scope="col">Pengarang</th><th scope="col">Penerbit</th><th scope="col">Tahun</th><th scope="col">Stok</th><th scope="col">Aksi</th></tr></thead>
  <tbody id="books">
  <?php foreach ($books as $b): ?>
    <tr data-id="<?= e($b['id_buku']) ?>"><td class="code"><?= e($b['id_buku']) ?></td><td class="title"><?= e($b['judul']) ?></td>
      <td><?= e($b['pengarang']) ?></td><td><?= e($b['penerbit']) ?></td><td><?= e($b['tahun_terbit']) ?></td><td class="stock"><?= e($b['stok']) ?></td>
      <td><div class="row-actions">
        <a class="btn edit" href="/buku/form.php?id=<?= e($b['id_buku']) ?>">Edit</a>
        <form method="post" action="/buku/hapus.php" onsubmit="return confirm('Hapus buku ini?')">
          <?= csrf() ?><input type="hidden" name="id" value="<?= e($b['id_buku']) ?>"><button class="btn delete">Hapus</button>
        </form>
      </div></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$books): ?><tr><td class="empty" colspan="7">Buku tidak ditemukan.</td></tr><?php endif; ?>
</tbody>
</table></div>
</section>
<div class="foot"><span id="count"><?= count($books) ?> buku</span></div>
<?php endPage(); ?>
