<?php page($editing ? 'Edit Buku' : 'Tambah Buku', 'buku'); ?>
<div class="heading"><h1><?= $editing ? 'Edit Buku' : 'Tambah Buku' ?></h1></div>
<section class="panel form-panel">
  <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
  <?= csrf() ?>
  <div class="fields">
  <label>ID Buku<input name="id_buku" maxlength="4" required placeholder="B008" value="<?= e($book['id_buku']) ?>" <?php if ($editing): ?>readonly<?php endif; ?>></label>
  <label>Judul<input name="judul" maxlength="100" required value="<?= e($book['judul']) ?>"></label>
  <label>Pengarang<input name="pengarang" maxlength="50" required value="<?= e($book['pengarang']) ?>"></label>
  <label>Penerbit<input name="penerbit" maxlength="50" value="<?= e($book['penerbit']) ?>"></label>
  <label>Tahun Terbit<input name="tahun_terbit" type="number" min="1900" max="2100" value="<?= e($book['tahun_terbit']) ?>"></label>
  <label>Stok<input name="stok" type="number" min="0" max="2147483647" required value="<?= e($book['stok']) ?>"></label>
</div>
  <div class="action-set"><button class="btn btn-primary">Simpan</button>
    <a class="btn btn-outline-secondary" href="/buku/">Batal</a>
  </div>
</form>
</section>
<?php endPage(); ?>
