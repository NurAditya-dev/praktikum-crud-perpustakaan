export async function api(url, method = 'GET', body) {
  const response = await fetch(url, {
    method, headers: body ? { 'Content-Type': 'application/json' } : {},
    body: body ? JSON.stringify(body) : undefined
  });
  const data = await response.json();
  if (!response.ok) throw new Error(data.message || 'Permintaan gagal.');
  return data;
}

export function message(text, error = false, box = document.querySelector('#message')) {
  box.textContent = text;
  box.className = 'alert alert-' + (error ? 'danger' : 'success');
  box.hidden = !text;
}

export function cell(tr, text, cls = '') {
  const td = tr.insertCell();
  td.textContent = text ?? '—';
  td.className = cls;
  return td;
}

export function empty(tbody, label) {
  const td = cell(tbody.insertRow(), label, 'empty');
  td.colSpan = 7;
}

export function action(container, label, cls, callback) {
  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'btn ' + cls;
  button.textContent = label;
  button.addEventListener('click', async () => {
    button.disabled = true;
    try { await callback(); } catch (error) { message(error.message, true); }
    finally { button.disabled = false; }
  });
  container.append(button);
}

export function actions(tr) {
  const group = document.createElement('div');
  group.className = 'row-actions';
  tr.insertCell().append(group);
  return group;
}
