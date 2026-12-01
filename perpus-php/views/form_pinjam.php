<?php page('Pinjam Buku', 'peminjaman'); ?>
<div class="heading"><h1>Pinjam Buku</h1></div>
<section class="panel form-panel">
  <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post"><?= csrf() ?><div class="fields"><label>Anggota<select name="id_anggota" required><option value="">Pilih anggota</option>
<?php foreach ($members as $m): ?><option value="<?= e($m['id_anggota']) ?>" <?php if ($m['id_anggota'] === $data['id_anggota']): ?>selected<?php endif; ?>><?= e($m['id_anggota']) ?> · <?= e($m['nama']) ?></option><?php endforeach; ?>
</select></label>
<label>Buku<select name="id_buku" required><option value="">Pilih buku</option>
<?php foreach ($books as $b): ?><option value="<?= e($b['id_buku']) ?>" <?php if ($b['id_buku'] === $data['id_buku']): ?>selected<?php endif; ?>><?= e($b['id_buku']) ?> · <?= e($b['judul']) ?> (stok <?= e($b['stok']) ?>)</option><?php endforeach; ?>
</select></label>
<label>Tanggal Pinjam<input name="tgl_pinjam" type="date" required value="<?= e($data['tgl_pinjam']) ?>"></label></div>
    <div class="action-set"><button class="btn btn-success">Pinjam</button><a class="btn btn-outline-secondary" href="/peminjaman/">Batal</a></div>
  </form>
</section>
<?php endPage(); ?>
