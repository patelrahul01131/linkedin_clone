<?php
session_start();
if (isset($_SESSION['user_id'])) {
  header('Location: feed.php');
  exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>LinkedIn Clone — Login / Signup</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <div class="container auth-container">
    <div class="card">
      <h1>Welcome</h1>
      <div class="tabs">
        <button id="showLogin">Login</button><br><br>
        <button id="showSignup">Signup</button>
      </div>

      <?php if(!empty($_SESSION['error'])): ?>
        <div class="alert error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
      <?php endif; ?>
      <?php if(!empty($_SESSION['success'])): ?>
        <div class="alert success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
      <?php endif; ?>

      <form id="loginForm" action="login.php" method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
      </form>

      <form id="signupForm" action="register.php" method="post" style="display:none;">
        <input type="text" name="name" placeholder="Full name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Create Account</button>
        <a href="showLogin"></a>
      </form>

    </div>
  </div>
  <script src="assets/js/script.js"></script>
</body>
</html>
