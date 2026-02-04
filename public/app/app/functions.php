<?php
require_once __DIR__.'/config.php';
function e(string $str): string { return htmlspecialchars($str, ENT_QUOTES); }
function redirect(string $url): void { header("Location: $url"); exit; }
function isLoggedIn(): bool { return isset($_SESSION['user_id']); }
function isAdmin(): bool { return isset($_SESSION['user_id']) && $_SESSION['user_id'] == ADMIN_ID; }