<?php
// db.php — update credentials below
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'linkedin_clone';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
  http_response_code(500);
  echo "DB Connection failed: " . $mysqli->connect_error;
  exit;
}
// set charset
$mysqli->set_charset('utf8mb4');

function esc($s) {
  return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
