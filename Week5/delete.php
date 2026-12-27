<?php
require_once'session_config.php'; 
require 'auth_check.php'; 
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT SubjectID, Title, ImagePath FROM Subject WHERE SubjectID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Subject WHERE SubjectID = :id');
        $del->execute(['id' => $id]);

        if (!empty($record['ImagePath'])) {
            $path = __DIR__ . '/Uploads/' . basename($record['ImagePath']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This subject could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Subject | StudyPoint</title>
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
  <nav class="main-nav">
    <ul>
      <li><a href="index.php#home">Home</a></li>
      <li><a href="index.php#subjects">Subjects</a></li>
      <li><a href="index.php#resources">Resources</a></li>
      <li><a href="index.php#videos">Videos</a></li>
      <li><a href="index.php#tips">Study Tips</a></li>
      <li><a href="add.php">Add Subject</a></li>
    </ul>
  </nav>
  <div class="container">
    <main>
      <section id="delete-subject">
        <h2>Delete Subject</h2>

        <?php if ($error): ?>
          <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete
           <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>
        <p>This cannot be undone.</p>

        <form method="post">
          <button type="submit">Yes, delete</button>
          <a href="index.php">Cancel</a>
        </form>
      </section>
    </main>
  </div>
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