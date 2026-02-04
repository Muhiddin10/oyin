<?php
require_once '../../app/functions.php';
if (!isAdmin() || empty($_FILES['thumbnail'])) die('No file');
$fname = basename($_FILES['thumbnail']['name']);
$dest = __DIR__.'/../uploads/'.time().'_'.$fname;
move_uploaded_file($_FILES['thumbnail']['tmp_name'], $dest);
echo json_encode(['file' => basename($dest)]);