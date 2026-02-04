<?php
require_once '../app/functions.php';
$slug = $_GET['slug'] ?? '';
$game = new Game($pdo);
$g = $game->getBySlug($slug);
if (!$g) { http_response_code(404); die('Game not found'); }
$game->incrementViews($g['id']);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= e($g['title']) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h1><?= e($g['title']) ?></h1>
<p><?= e($g['description']) ?></p>

<div id="game-wrapper">
  <?php if (file_exists(__DIR__."/games/{$g['game_path']}/index.html")): ?>
    <iframe src="games/<?= $g['game_path'] ?>/index.html" width="800" height="600"></iframe>
  <?php else: ?>
    <p>Game file missing.</p>
  <?php endif; ?>
</div>

<p>Views: <?= $g['views'] ?> | Likes: <?= $g['likes'] ?> | Rating: <?= $g['rating'] ?>/5</p>

<?php if (isLoggedIn()): ?>
  <form action="like.php" method="post">
    <input type="hidden" name="game_id" value="<?= $g['id'] ?>">
    <button>Like</button>
  </form>
  <form action="rate.php" method="post">
    <input type="hidden" name="game_id" value="<?= $g['id'] ?>">
    <select name="rating">
      <?php for ($i = 1; $i <= 5; $i++): ?>
        <option value="<?= $i ?>"><?= $i ?></option>
      <?php endfor; ?>
    </select>
    <button>Rate</button>
  </form>
<?php endif; ?>

</body>
</html>