import { Router } from 'express';
import { pool, RequestError } from './db.js';

const router = Router();
function bookValues(body = {}, id = body.id_buku) {
  const text = value => typeof value === 'string' ? value.trim() : '';
  const title = text(body.judul);
  const author = text(body.pengarang);
  const publisher = text(body.penerbit);
  const year = String(body.tahun_terbit ?? '').trim();
  const stock = String(body.stok ?? '').trim();
  if (!/^B[0-9]{3}$/.test(id)) throw new RequestError(422, 'ID buku harus berformat Bxxx, contoh B008.');
  if (!title || !author) throw new RequestError(422, 'Judul dan pengarang wajib diisi.');
  if ([...title].length > 100 || [...author].length > 50 || [...publisher].length > 50)
    throw new RequestError(422, 'Judul maksimal 100 karakter. Pengarang dan penerbit maksimal 50 karakter.');
  if (year && (!/^[0-9]{4}$/.test(year) || +year < 1900 || +year > 2100))
    throw new RequestError(422, 'Tahun terbit harus antara 1900 dan 2100.');
  if (!/^[0-9]{1,10}$/.test(stock) || +stock > 2147483647)
    throw new RequestError(422, 'Stok harus berupa bilangan bulat antara 0 dan 2147483647.');
  return [title, author, publisher || null, year ? Number(year) : null, Number(stock), id];
}

router.get('/', async (req, res) => {
  const pattern = '%' + String(req.query.q ?? '').trim() + '%';
  const [rows] = await pool.execute(
    'SELECT * FROM buku WHERE judul LIKE ? OR pengarang LIKE ? ORDER BY id_buku', [pattern, pattern]);
  res.json(rows);
});

router.get('/:id', async (req, res) => {
  const [rows] = await pool.execute('SELECT * FROM buku WHERE id_buku=?', [req.params.id]);
  if (!rows.length) throw new RequestError(404, 'Buku tidak ditemukan.');
  res.json(rows[0]);
});

router.post('/', async (req, res) => {
  await pool.execute('INSERT INTO buku (judul,pengarang,penerbit,tahun_terbit,stok,id_buku) VALUES (?,?,?,?,?,?)',
    bookValues(req.body));
  res.status(201).json({ message: 'Buku berhasil disimpan.' });
});

router.put('/:id', async (req, res) => {
  const [result] = await pool.execute('UPDATE buku SET judul=?,pengarang=?,penerbit=?,tahun_terbit=?,stok=? WHERE id_buku=?',
    bookValues(req.body, req.params.id));
  if (!result.affectedRows) throw new RequestError(404, 'Buku tidak ditemukan.');
  res.json({ message: 'Buku berhasil disimpan.' });
});

router.delete('/:id', async (req, res) => {
  const [result] = await pool.execute('DELETE FROM buku WHERE id_buku=?', [req.params.id]);
  if (!result.affectedRows) throw new RequestError(404, 'Buku tidak ditemukan.');
  res.json({ message: 'Buku berhasil dihapus.' });
});

export default router;
