import { api, message, cell, empty, actions, action } from './ui.js';

const dialog = document.querySelector('#editor');
const form = document.querySelector('#book-form');
const search = document.querySelector('#search');
const formError = document.querySelector('#form-error');
let editing = null;
let version = 0;

async function loadBooks() {
  const current = ++version;
  const books = await api('/api/buku?q=' + encodeURIComponent(search.elements.q.value));
  if (current !== version) return;
  const body = document.querySelector('#books');
  body.replaceChildren();
  for (const b of books) {
    const tr = body.insertRow();
    tr.dataset.id = b.id_buku;
    cell(tr, b.id_buku, 'code');
    cell(tr, b.judul, 'title');
    cell(tr, b.pengarang);
    cell(tr, b.penerbit);
    cell(tr, b.tahun_terbit);
    cell(tr, b.stok, 'stock');
    const buttons = actions(tr);
    action(buttons, 'Edit', 'edit', async () => openForm(await api('/api/buku/' + b.id_buku)));
    action(buttons, 'Hapus', 'delete', async () => {
      if (!confirm('Hapus buku ' + b.id_buku + '?')) return;
      const result = await api('/api/buku/' + b.id_buku, 'DELETE');
      message(result.message);
      await loadBooks();
    });
  }
  if (!books.length) empty(body, 'Buku tidak ditemukan.');
  document.querySelector('#count').textContent = books.length + ' buku';
}

function openForm(book) {
  message('');
  editing = book?.id_buku || null;
  form.reset();
  for (const input of form.querySelectorAll('input')) input.value = book?.[input.name] ?? '';
  if (!editing) form.elements.stok.value = 0;
  form.elements.id_buku.readOnly = Boolean(editing);
  document.querySelector('#dialog-title').textContent = editing ? 'Edit Buku' : 'Tambah Buku';
  message('', false, formError);
  dialog.showModal();
}

document.querySelector('#add-book').onclick = () => openForm(null);
document.querySelector('#cancel').onclick = () => dialog.close();
form.addEventListener('submit', async event => {
  event.preventDefault();
  const button = form.querySelector('[type=submit],button');
  button.disabled = true;
  try {
    const body = Object.fromEntries(new FormData(form));
    const result = await api(editing ? '/api/buku/' + editing : '/api/buku', editing ? 'PUT' : 'POST', body);
    dialog.close();
    message(result.message);
    await loadBooks();
  } catch (error) { message(error.message, true, dialog.open ? formError : undefined); }
  finally { button.disabled = false; }
});
search.addEventListener('submit', event => {
  event.preventDefault();
  message('');
  loadBooks().catch(error => message(error.message, true));
});
loadBooks().catch(error => message(error.message, true));
