<?php page('Data Peminjaman', 'peminjaman'); ?>
<div class="heading"><h1>Data Peminjaman</h1><a class="btn btn-success" href="/peminjaman/tambah.php">+ Pinjam Buku</a></div>

<section class="panel" aria-label="Riwayat peminjaman">
  <form class="filter" method="get" id="filter"><label for="status">Status</label><select id="status" name="status" onchange="this.form.submit()"><option value="" <?php if ($status === ''): ?>selected<?php endif; ?>>Semua</option><option value="dipinjam" <?php if ($status === 'dipinjam'): ?>selected<?php endif; ?>>Dipinjam</option><option value="kembali" <?php if ($status === 'kembali'): ?>selected<?php endif; ?>>Kembali</option></select><noscript><button>Terapkan</button></noscript></form>
  <div class="scroll"><table aria-label="Daftar peminjaman">
  <thead><tr><th scope="col">ID</th><th scope="col">Anggota</th><th scope="col">Judul Buku</th><th scope="col">Tgl Pinjam</th><th scope="col">Tgl Kembali</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
  <tbody id="loans">
  <?php foreach ($loans as $p): ?>
    <tr data-id="<?= e($p['id_pinjam']) ?>"><td class="code"><?= e($p['id_pinjam']) ?></td><td><?= e($p['nama']) ?></td><td class="title"><?= e($p['judul']) ?></td>
      <td><?= e($p['tgl_pinjam']) ?></td><td><?php if ($p['tgl_kembali']): ?><?= e($p['tgl_kembali']) ?><?php else: ?>—<?php endif; ?></td>
      <td><?php if ($p['status'] === 'kembali'): ?><span class="pill">Kembali</span><?php else: ?>
        <?php if ($p['hari_terlambat'] > 0): ?><span class="pill late">Terlambat <?= e($p['hari_terlambat']) ?> hari</span><?php else: ?><span class="pill out">Dipinjam</span><?php endif; ?><?php endif; ?>
      </td><td><div class="row-actions">
        <?php if ($p['status'] === 'dipinjam'): ?><form method="post" action="/peminjaman/aksi.php">
            <?= csrf() ?><input type="hidden" name="id" value="<?= e($p['id_pinjam']) ?>"><input type="hidden" name="aksi" value="kembali"><button class="btn return">Kembalikan</button>
          </form><?php endif; ?>
        <form method="post" action="/peminjaman/aksi.php" onsubmit="return confirm('Hapus transaksi ini?')">
            <?= csrf() ?><input type="hidden" name="id" value="<?= e($p['id_pinjam']) ?>"><input type="hidden" name="aksi" value="hapus"><button class="btn delete">Hapus</button>
          </form>
      </div></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$loans): ?><tr><td class="empty" colspan="7">Belum ada transaksi.</td></tr><?php endif; ?>
</tbody>
</table></div>
</section>
<div class="foot"><span id="count"><?= count($loans) ?> transaksi</span><span>Masa pinjam 7 hari</span></div>
<?php endPage(); ?>
