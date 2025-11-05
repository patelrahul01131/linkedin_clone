<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';

if (!$email || !$pass) { $_SESSION['error'] = 'Enter credentials.'; header('Location: index.php'); exit; }

$stmt = $mysqli->prepare('SELECT id, name, password FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->bind_result($id, $name, $hash);
if ($stmt->fetch() && password_verify($pass, $hash)) {
  // login
  session_regenerate_id(true);
  $_SESSION['user_id'] = $id;
  $_SESSION['user_name'] = $name;
  header('Location: feed.php'); exit;
} else {
  $_SESSION['error'] = 'Invalid email or password.';
  header('Location: index.php'); exit;
}
