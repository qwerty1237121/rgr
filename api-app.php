<?php
require __DIR__ . '/config.php';
$pageTitle = 'API-демо';
include __DIR__ . '/includes/header.php';
$csrf = $_SESSION['csrf'];
?>
<h1>API-демо</h1>
<p id="status">Загрузка…</p>

<form id="add-form">
  <input type="text" name="title"   placeholder="Заголовок" required>
  <textarea name="content" placeholder="Описание (≥20 симв.)" required></textarea>
  <select name="genre" required>
    <option value="">— жанр —</option>
    <option>Роман</option><option>Рассказ</option><option>Поэзия</option>
  </select>
  <button type="submit">Добавить</button>
</form>

<ul id="list"></ul>

<script>
const CSRF = <?= json_encode($csrf) ?>;
const statusEl = document.getElementById('status');
const listEl = document.getElementById('list');

async function load() {
  statusEl.textContent = 'Загрузка…';
  try {
    const r = await fetch('api-books.php');
    const j = await r.json();
    if (!j.ok) throw new Error(j.error);
    listEl.innerHTML = '';
    if (!j.data.length) { statusEl.textContent = 'Список пуст'; return; }
    j.data.forEach(b => {
      const li = document.createElement('li');
      const t = document.createElement('span'); t.textContent = b.title + ' — ' + b.genre;
      const del = document.createElement('button'); del.textContent = 'Удалить';
      del.addEventListener('click', async () => {
        const rr = await fetch('api-books.php', {
          method: 'DELETE',
          headers: { 'X-CSRF-Token': CSRF, 'Content-Type': 'application/json' },
          body: JSON.stringify({ id: b.id })
        });
        const jj = await rr.json();
        if (!jj.ok) { statusEl.textContent = 'Ошибка: ' + jj.error; return; }
        load();
      });
      li.append(t, ' ', del);
      listEl.appendChild(li);
    });
    statusEl.textContent = 'OK, записей: ' + j.data.length;
  } catch (e) {
    statusEl.textContent = 'Ошибка сети: ' + e.message;
  }
}

document.getElementById('add-form').addEventListener('submit', async e => {
  e.preventDefault();
  const fd = new FormData(e.target);
  const payload = { title: fd.get('title'), content: fd.get('content'), genre: fd.get('genre') };
  try {
    const r = await fetch('api-books.php', {
      method: 'POST',
      headers: { 'X-CSRF-Token': CSRF, 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const j = await r.json();
    if (!j.ok) { statusEl.textContent = 'Ошибка: ' + j.error; return; }
    e.target.reset();
    load();
  } catch (err) { statusEl.textContent = 'Сеть: ' + err.message; }
});

load();
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>