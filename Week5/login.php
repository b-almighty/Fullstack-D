<?php
require_once 'session_config.php';
require 'connect.php';
 
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();
 
    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
 
        header('Location: index.php');
        exit;
    }
 
    $error = 'Incorrect username or password.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Subject | StudyPoint</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <img src="images/logo.jpg" alt="StudyPoint logo" class="logo">
    <div>
      <h1>Study Point</h1>
      <p class="tagline">Learn anything, anytime.</p>
    </div>
  </header>

<?php if ($error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form method="post">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Login</button>
</form>
<p class="auth-switch">
      Don't have an account? <a href="register.php">Register here</a>
    </p>


  <footer class="site-footer">
    <div class="footer-col">
      <h4>StudyPoint</h4>
      <p>Free learning resources for every student.</p>
    </div>
    <div class="footer-col">
      <h4>Explore</h4>
      <ul>
        <li><a href="index.php#subjects">Subjects</a></li>
        <li><a href="index.php#resources">Resources</a></li>
        <li><a href="index.php#videos">Videos</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Contact</h4>
      <p><a href="mailto:info@studypoint.com">info@studypoint.com</a></p>
    </div>
    <p class="copyright">&copy; 2026 StudyPoint. All rights reserved.</p>
  </footer>

</body>
</html>

