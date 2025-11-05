<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: feed.php'); exit; }

$content = trim($_POST['content'] ?? '');
if (!$content) { $_SESSION['error'] = 'Post cannot be empty.'; header('Location: feed.php'); exit; }

$image_path = null;
if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
  $uploaddir = 'uploads/';
  if (!is_dir($uploaddir)) mkdir($uploaddir, 0755, true);
  $tmp = $_FILES['image']['tmp_name'];
  $name = basename($_FILES['image']['name']);
  $ext = pathinfo($name, PATHINFO_EXTENSION);
  $allowed = ['jpg','jpeg','png','gif'];
  if (in_array(strtolower($ext), $allowed)) {
    $newname = $uploaddir . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    if (move_uploaded_file($tmp, $newname)) $image_path = $newname;
  }
}

$stmt = $mysqli->prepare('INSERT INTO posts (user_id, content, image_path) VALUES (?, ?, ?)');
$stmt->bind_param('iss', $_SESSION['user_id'], $content, $image_path);
$stmt->execute();
header('Location: feed.php'); exit;
