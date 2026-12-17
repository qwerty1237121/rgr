<label>Заголовок (3–120)</label>
    <input type="text" name="title" value="<?= e($formData['title']) ?>">
    <?php if (!empty($formErrors['title'])): ?><div class="error"><?= e($formErrors['title']) ?></div><?php endif; ?>
  </div>

  <div class="form-row">
    <label>Описание (20–3000)</label>
    <textarea name="content"><?= e($formData['content']) ?></textarea>
    <?php if (!empty($formErrors['content'])): ?><div class="error"><?= e($formErrors['content']) ?></div><?php endif; ?>
  </div>

  <div class="form-row">
    <label>Жанр</label>
    <select name="genre">
      <option value="">— выберите —</option>
      <?php foreach ($GENRES as $g): ?>
        <option value="<?= e($g) ?>" <?= $formData['genre'] === $g ? 'selected' : '' ?>><?= e($g) ?></option>
      <?php endforeach; ?>
    </select>
    <?php if (!empty($formErrors['genre'])): ?><div class="error"><?= e($formErrors['genre']) ?></div><?php endif; ?>
  </div>

  <button type="submit"><?= $action === 'edit' ? 'Сохранить' : 'Добавить' ?></button>
</form>

<h2>Список книг (<?= count($rows) ?>)</h2>
<table>
<thead><tr><th>ID</th><th>Название</th><th>Жанр</th><th>Дата</th><th></th></tr></thead>
<tbody>
<?php foreach ($rows as $r): ?>
  <tr>
    <td><?= (int)$r['id'] ?></td>
    <td><?= e($r['title']) ?></td>
    <td><?= e($r['genre']) ?></td>
    <td><?= e($r['created_at']) ?></td>
    <td>
      <a href="admin.php?action=edit&id=<?= (int)$r['id'] ?>">Править</a> ·
      <a href="admin.php?action=delete&id=<?= (int)$r['id'] ?>">Удалить</a>
    </td>
  </tr>
<?php endforeach; ?>
</tbody>
</table>

<?php include __DIR__ . '/includes/footer.php'; ?>