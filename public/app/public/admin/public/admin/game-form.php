<?php
require_once '../../app/functions.php';
if (!isAdmin()) redirect('../login.php');
$cat = new Category($pdo);
$categories = $cat->all();
$game = new Game($pdo);
$id = $_GET['id'] ?? null;
$g = $id ? $game->getById($id) : [];
?>
<form action="game-save.php" method="post" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?= $id ?>">
  <label>Title: <input name="title" value="<?= e($g['title'] ?? '') ?>" required></label><br>
  <label>Slug: <input name="slug" value="<?= e($g['slug'] ?? '') ?>" required></label><br>
  <label>Description<br><textarea name="description"><?= e($g['description'] ?? '') ?></textarea></label><br>
  <label>Category:
    <select name="category_id">
      <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id'] ?>" <?= ($g['category_id'] ?? 0)==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label><br>
  <label>Game folder name: <input name="game_path" value="<?= e($g['game_path'] ?? '') ?>"></label><br>
  <label>Thumbnail: <input type="file" name="thumbnail"></label><br>
  <button>Save</button>
</form>