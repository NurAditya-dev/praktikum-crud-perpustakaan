import { api, message, cell, empty, actions, action } from './ui.js';

const form = document.querySelector('#loan-form');
const status = document.querySelector('#status');
let version = 0;
function today() {
  const now = new Date();
  return new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
}
async function refreshOptions() {
  const [members, books] = await Promise.all([api('/api/anggota'), api('/api/buku')]);
  const memberSelect = form.elements.id_anggota;
  const bookSelect = form.elements.id_buku;
  memberSelect.replaceChildren(new Option('Pilih anggota', ''));
  bookSelect.replaceChildren(new Option('Pilih buku', ''));
  for (const m of members) memberSelect.add(new Option(m.id_anggota + ' · ' + m.nama, m.id_anggota));
  for (const b of books.filter(b => b.stok > 0))
    bookSelect.add(new Option(b.id_buku + ' · ' + b.judul + ' (stok ' + b.stok + ')', b.id_buku));
}
async function loadLoans() {
  const current = ++version;
  const loans = await api('/api/peminjaman?status=' + encodeURIComponent(status.value));
  if (current !== version) return;
  const body = document.querySelector('#loans');
  body.replaceChildren();
  for (const p of loans) {
    const tr = body.insertRow();
    tr.dataset.id = p.id_pinjam;
    cell(tr, p.id_pinjam, 'code');
    cell(tr, p.nama);
    cell(tr, p.judul, 'title');
    cell(tr, p.tgl_pinjam);
    cell(tr, p.tgl_kembali);
    const late = p.hari_terlambat > 0;
    const returned = p.status === 'kembali';
    const badge = document.createElement('span');
    badge.className = 'pill' + (returned ? '' : late ? ' late' : ' out');
    badge.textContent = returned ? 'Kembali' : late ? 'Terlambat ' + p.hari_terlambat + ' hari' : 'Dipinjam';
    tr.insertCell().append(badge);
    const buttons = actions(tr);
    if (!returned) action(buttons, 'Kembalikan', 'return', () => change(p.id_pinjam, true));
    action(buttons, 'Hapus', 'delete', () => change(p.id_pinjam, false));
  }
  if (!loans.length) empty(body, 'Belum ada transaksi.');
  document.querySelector('#count').textContent = loans.length + ' transaksi';
}
async function refresh() {
  await Promise.all([refreshOptions(), loadLoans()]);
}
async function change(id, returning) {
  if (!returning && !confirm('Hapus transaksi ini?')) return;
  const url = '/api/peminjaman/' + id + (returning ? '/kembali' : '');
  const result = await api(url, returning ? 'PATCH' : 'DELETE');
  message(result.message);
  await refresh();
}

status.addEventListener('change', () => loadLoans().catch(error => message(error.message, true)));
form.addEventListener('submit', async event => {
  event.preventDefault();
  const button = form.querySelector('button');
  button.disabled = true;
  try {
    const result = await api('/api/peminjaman', 'POST', Object.fromEntries(new FormData(form)));
    message(result.message);
    form.reset();
    form.elements.tgl_pinjam.value = today();
    await refresh();
  } catch (error) { message(error.message, true); }
  finally { button.disabled = false; }
});
form.elements.tgl_pinjam.value = today();
refresh().catch(error => message(error.message, true));
