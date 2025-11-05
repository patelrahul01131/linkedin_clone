<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.php'); exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';

if (!$name || !$email || !$pass) {
  $_SESSION['error'] = 'Please fill all fields.';
  header('Location: index.php'); exit;
}

// check existing email
$stmt = $mysqli->prepare('SELECT id FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
  $_SESSION['error'] = 'Email already registered.';
  header('Location: index.php'); exit;
}
$stmt->close();

$hash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = $mysqli->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $name, $email, $hash);
if ($stmt->execute()) {
  $_SESSION['success'] = 'Registered. Please login.';
  header('Location: index.php'); exit;
} else {
  $_SESSION['error'] = 'Registration failed.';
  header('Location: index.php'); exit;
}
