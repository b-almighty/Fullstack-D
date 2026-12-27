<?php
require_once 'session_config.php'; 
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT SubjectID, Title, Description, ImagePath, AltText, DurationWeeks, LevelID
     FROM Subject WHERE SubjectID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$errors = [];

$title       = $record['Title'];
$description = $record['Description'];
$imagePath   = $record['ImagePath'];
$altText     = $record['AltText'];
$duration    = (string) $record['DurationWeeks'];
$levelID     = (string) $record['LevelID'];
$currentImage=$record['ImagePath'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $altText     = trim($_POST['alt_text'] ?? '');
    $duration    = trim($_POST['duration'] ?? '');
    $levelID     = trim($_POST['level_id'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if ($description === '' || mb_strlen($description) > 255) {
        $errors[] = 'Description is required and must be 255 characters or fewer.';
    }
    if ($altText === '' || mb_strlen($altText) > 255) {
        $errors[] = 'Alt text is required and must be 255 characters or fewer.';
    }

    // Duration: whole number of weeks, 1–52
    $durationInt = filter_var($duration, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 52]
    ]);
    if ($durationInt === false) {
        $errors[] = 'Duration must be a whole number of weeks between 1 and 52.';
    }

    $levelInt = filter_var($levelID, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 4]
    ]);
    if ($levelInt === false) {
        $errors[] = 'Level must be a whole number between 1 and 4.';
    }

    // ---- Image upload ----
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
                try {
            $stmt = $pdo->prepare(
                'UPDATE Subject
                 SET Title = :title,
                     Description = :description,
                     ImagePath = COALESCE(:image, ImagePath),
                     AltText = :alt,
                     DurationWeeks = :duration,
                     LevelID = :level
                 WHERE SubjectID = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'image'       => $imageFile, // NULL keeps the current image
                'alt'         => $altText,
                'duration'    => $durationInt,
                'level'       => $levelInt,
                'id'          => $id
            ]);

            if ($imageFile !== null && !empty($record['ImagePath'])) {
                $oldPath = __DIR__ . '/Uploads/' . basename($record['ImagePath']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Subject | StudyPoint</title>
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
      <section id="edit-subject">
        <h2>Edit Subject</h2>

        <?php if ($errors): ?>
          <ul class="errors">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
          <?php endforeach; ?>
          </ul>
        <?php endif; ?>

<form method="post" enctype="multipart/form-data">
          <label>Title
            <input type="text" name="title" maxlength="100"
                   value="<?= htmlspecialchars($title) ?>">
          </label>

          <label>Description
            <textarea name="description" maxlength="255"><?= htmlspecialchars($description) ?></textarea>
          </label>

          <label>Image alt text
            <input type="text" name="alt_text" maxlength="255"
                   value="<?= htmlspecialchars($altText) ?>">
          </label>

          <label>Duration (weeks)
            <input type="number" name="duration" min="1" max="52"
                   value="<?= htmlspecialchars($duration) ?>">
          </label>

          <label>Level (1–4)
            <input type="number" name="level_id" min="1" max="4"
                   value="<?= htmlspecialchars($levelID) ?>">
          </label>

            <?php if (!empty($currentImage)): ?>
            <p>Current image:<br>
               <img src="Uploads/<?= htmlspecialchars($currentImage) ?>" alt="" width="120"><br>
               Leave the file box empty to keep it.</p>
          <?php endif; ?>

          <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
         <input type="file" id="file" name="file"
                accept="image/jpeg,image/png,image/webp">

          <button type="submit">Save changes</button>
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