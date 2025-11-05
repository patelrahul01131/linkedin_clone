<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: feed.php'); exit; }

// ensure owner
$stmt = $mysqli->prepare('SELECT image_path FROM posts WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $id, $_SESSION['user_id']);
$stmt->execute();
$stmt->bind_result($image_path);
if ($stmt->fetch()) {
  $stmt->close();
  $stmt2 = $mysqli->prepare('DELETE FROM posts WHERE id = ?');
  $stmt2->bind_param('i', $id);
  $stmt2->execute();
  if ($image_path && file_exists($image_path)) unlink($image_path);
}
header('Location: feed.php'); exit;
