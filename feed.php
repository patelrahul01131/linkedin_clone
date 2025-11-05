<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

// fetch posts
$query = "SELECT p.id, p.content, p.image_path, p.created_at, u.id as user_id, u.name
          FROM posts p JOIN users u ON p.user_id = u.id
          ORDER BY p.created_at DESC";
$res = $mysqli->query($query);
$posts = [];
while ($row = $res->fetch_assoc()) $posts[] = $row;

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Feed — LinkedIn Clone</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header class="topbar">
    <div class="container">
      <div class="brand">LinkedIn Clone</div>
      <div class="profile">Hello, <?php echo esc($_SESSION['user_name']); ?> — <a href="logout.php">Logout</a></div>
    </div>
  </header>

  <main class="container main-grid">
    <section class="create-post card">
      <h2>Create Post</h2>
      <?php if(!empty($_SESSION['error'])): ?>
        <div class="alert error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
      <?php endif; ?>
      <form action="create_post.php" method="post" enctype="multipart/form-data">
        <textarea name="content" placeholder="What's on your mind?" required></textarea>
        <input type="file" name="image" accept="image/*">
        <button type="submit">Post</button>
      </form>
    </section>

    <section class="feed card">
      <h2>Feed</h2>
      <?php if (count($posts) === 0): ?>
        <p>No posts yet — be the first!</p>
      <?php else: foreach($posts as $p): ?>
        <article class="post">
          <div class="post-header">
            <strong><?php echo esc($p['name']); ?></strong>
            <time><?php echo esc($p['created_at']); ?></time>
          </div>
          <div class="post-body">
            <p><?php echo nl2br(esc($p['content'])); ?></p>
            <?php if ($p['image_path']): ?>
              <img src="<?php echo esc($p['image_path']); ?>" alt="post image" class="post-image">
            <?php endif; ?>
          </div>
          <div class="post-actions">
            <?php if ($p['user_id'] == $_SESSION['user_id']): ?>
              <a href="delete_post.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Delete post?')">Delete</a>
              <a href="edit_post.php?id=<?php echo $p['id']; ?>">Edit</a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; endif; ?>
    </section>
  </main>

  <script src="assets/js/script.js"></script>
</body>
</html>
