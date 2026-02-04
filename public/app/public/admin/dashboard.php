<?php
require_once '../../app/functions.php';
if (!isAdmin()) redirect('../login.php');
$game = new Game($pdo);
$games = $game->list();
?>
<h1>Admin Dashboard</h1>
<a href="game-form.php">Add Game</a>
<table border="1" cellpadding="6">
<tr><th>Title</th><th>Category</th><th>Views</th><th>Likes</th><th></th></tr>
<?php foreach ($games as $g): ?>
<tr>
  <td><?= e($g['title']) ?></td>
  <td><?= e($g['category']) ?></td>
  <td><?= $g['views'] ?></td>
  <td><?= $g['likes'] ?></td>
  <td>
    <a href="game-form.php?id=<?= $g['id'] ?>">Edit</a>
    <a href="game-delete.php?id=<?= $g['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
  </td>
</tr>
<?php endforeach; ?>
</table>