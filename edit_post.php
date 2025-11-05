<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$id = intval($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  // show edit form
  $stmt = $mysqli->prepare('SELECT content FROM posts WHERE id = ? AND user_id = ?');
  $stmt->bind_param('ii', $id, $_SESSION['user_id']);
  $stmt->execute();
  $stmt->bind_result($content);
  if (!$stmt->fetch()) { header('Location: feed.php'); exit; }
  ?>
  <!doctype html>
  <html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Edit Post</title>
  <link rel="stylesheet" href="assets/css/styles.css"></head><body>
    <div class="container">
      <form action="edit_post.php?id=<?php echo $id; ?>" method="post">
        <textarea name="content" required><?php echo htmlspecialchars($content); ?></textarea>
        <button type="submit">Save</button>
      </form>
    </div>
  </body></html>
  <?php
  exit;
}

// POST -> update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $new = trim($_POST['content'] ?? '');
  if ($new === '') { header('Location: feed.php'); exit; }
  $stmt = $mysqli->prepare('UPDATE posts SET content = ? WHERE id = ? AND user_id = ?');
  $stmt->bind_param('sii', $new, $id, $_SESSION['user_id']);
  $stmt->execute();
  header('Location: feed.php'); exit;
}
