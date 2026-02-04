<?php
require_once '../app/functions.php';
$game = new Game($pdo);
$popular   = $game->list('views DESC', 6);
$new       = $game->list('created_at DESC', 6);
$recommended = $game->list('rating DESC', 6);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Mini Portal</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header><h1>Mini Portal</h1></header>

<section>
  <h2>Popular</h2>
  <div class="cards">
    <?php foreach ($popular as $g): ?>
      <?= gameCard($g) ?>
    <?php endforeach; ?>
  </div>
</section>

<section>
  <h2>New</h2>
  <div class="cards">
    <?php foreach ($new as $g): ?>
      <?= gameCard($g) ?>
    <?php endforeach; ?>
  </div>
</section>

<section>
  <h2>Recommended</h2>
  <div class="cards">
    <?php foreach ($recommended as $g): ?>
      <?= gameCard($g) ?>
    <?php endforeach; ?>
  </div>
</section>

</body>
</html>
<?php
function gameCard(array $g): string {
    return <<<HTML
    <div class="card">
      <img src="uploads/{$g['thumbnail']}" alt="">
      <h3>{$g['title']}</h3>
      <p>{$g['description']}</p>
      <a href="{$g['slug']}">Play</a>
    </div>
HTML;
}