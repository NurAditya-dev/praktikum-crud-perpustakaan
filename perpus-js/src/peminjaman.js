import { Router } from 'express';
import { pool, transaction, RequestError } from './db.js';

const router = Router();
const history = `SELECT p.id_pinjam, p.id_buku, a.nama, b.judul, p.tgl_pinjam,
       p.tgl_kembali, p.status,
       CASE WHEN p.status = 'dipinjam'
            THEN GREATEST(DATEDIFF(CURDATE(), p.tgl_pinjam) - 7, 0)
            ELSE 0 END AS hari_terlambat
FROM peminjaman AS p
JOIN anggota AS a ON a.id_anggota = p.id_anggota
JOIN buku AS b ON b.id_buku = p.id_buku`;
router.get('/', async (req, res) => {
  const status = req.query.status;
  const filter = ['dipinjam', 'kembali'].includes(status);
  const sql = history + (filter ? ' WHERE p.status=?' : '') + ' ORDER BY p.tgl_pinjam DESC, p.id_pinjam DESC';
  const [rows] = await pool.execute(sql, filter ? [status] : []);
  res.json(rows);
});

router.post('/', async (req, res) => {
  const { id_anggota, id_buku, tgl_pinjam } = req.body || {};
  if (!/^A[0-9]{3}$/.test(id_anggota) || !/^B[0-9]{3}$/.test(id_buku))
    throw new RequestError(422, 'Pilih anggota dan buku yang valid.');
  const day = new Date(tgl_pinjam + 'T00:00:00Z');
  const now = new Date();
  const today = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
  if (!/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/.test(tgl_pinjam) || isNaN(day) ||
      day.toISOString().slice(0, 10) !== tgl_pinjam || tgl_pinjam < '1000-01-01' || tgl_pinjam > today)
    throw new RequestError(422, 'Tanggal pinjam harus valid dan tidak melewati hari ini.');
  await transaction(async conn => {
    const [books] = await conn.execute('SELECT stok FROM buku WHERE id_buku=? FOR UPDATE', [id_buku]);
    if (!books.length || books[0].stok < 1) throw new RequestError(409, 'Buku tidak tersedia atau stok habis.');
    await conn.execute('INSERT INTO peminjaman (id_anggota,id_buku,tgl_pinjam) VALUES (?,?,?)',
      [id_anggota, id_buku, tgl_pinjam]);
    await conn.execute('UPDATE buku SET stok=stok-1 WHERE id_buku=?', [id_buku]);
  });
  res.status(201).json({ message: 'Peminjaman berhasil dicatat.' });
});

async function change(id, action) {
  await transaction(async conn => {
    const [rows] = await conn.execute('SELECT id_buku,status FROM peminjaman WHERE id_pinjam=? FOR UPDATE', [id]);
    if (!rows.length) throw new RequestError(404, 'Transaksi tidak ditemukan.');
    const loan = rows[0];
    if (action === 'kembali') {
      if (loan.status !== 'dipinjam') throw new RequestError(409, 'Buku sudah dikembalikan.');
      await conn.execute("UPDATE peminjaman SET status='kembali',tgl_kembali=CURDATE() WHERE id_pinjam=?", [id]);
    } else {
      await conn.execute('DELETE FROM peminjaman WHERE id_pinjam=?', [id]);
    }
    if (loan.status === 'dipinjam')
      await conn.execute('UPDATE buku SET stok=stok+1 WHERE id_buku=?', [loan.id_buku]);
  });
}

router.patch('/:id/kembali', async (req, res) => {
  await change(req.params.id, 'kembali');
  res.json({ message: 'Buku berhasil dikembalikan.' });
});
router.delete('/:id', async (req, res) => {
  await change(req.params.id, 'hapus');
  res.json({ message: 'Transaksi berhasil dihapus.' });
});
export default router;
