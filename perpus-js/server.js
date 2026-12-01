import express from 'express';
import { fileURLToPath } from 'node:url';
import { pool, RequestError } from './src/db.js';
import buku from './src/buku.js';
import peminjaman from './src/peminjaman.js';

const app = express();
app.use(express.json({ limit: '32kb' }));
app.use('/assets', express.static(fileURLToPath(new URL('../assets/', import.meta.url))));
app.use(express.static(fileURLToPath(new URL('./public/', import.meta.url))));
app.use('/api/buku', buku);
app.use('/api/peminjaman', peminjaman);
app.get('/api/anggota', async (_req, res) => {
  const [members] = await pool.execute('SELECT id_anggota,nama FROM anggota ORDER BY id_anggota');
  res.json(members);
});
app.use('/api', (_req, res) => res.status(404).json({ message: 'Endpoint tidak ditemukan.' }));
app.use((err, _req, res, _next) => {
  const constraints = {
    ER_DUP_ENTRY: [409, 'ID buku sudah digunakan.'],
    ER_ROW_IS_REFERENCED_2: [409, 'Buku memiliki riwayat peminjaman dan tidak dapat dihapus.'],
    ER_NO_REFERENCED_ROW_2: [422, 'Anggota atau buku tidak ditemukan.']
  };
  if (err instanceof RequestError) return res.status(err.status).json({ message: err.message });
  if (constraints[err.code]) {
    const [status, message] = constraints[err.code];
    return res.status(status).json({ message });
  }
  if (err.type === 'entity.parse.failed') return res.status(400).json({ message: 'JSON tidak valid.' });
  console.error(err);
  res.status(500).json({ message: 'Terjadi kesalahan saat mengakses basis data.' });
});

const port = Number(process.env.PORT || 3000);
app.listen(port, '127.0.0.1', () => console.log('Perpustakaan berjalan di http://127.0.0.1:' + port));
