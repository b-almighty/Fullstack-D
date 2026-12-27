<?php
/*
$levels = [
  ["LevelID" => 1, "LevelName" => "Beginner"],
  ["LevelID" => 2, "LevelName" => "Intermediate"],
  ["LevelID" => 3, "LevelName" => "Advanced"]
];

$resources = [
  ["SubjectID" => 1, "Title" => "Mathematics",
   "Description" => "Algebra, calculus and statistics notes.",
   "ImagePath" => "images/math.jpg", "AltText" => "Math formulas on a board",
   "DurationWeeks" => 5, "LevelID" => 1],
  ["SubjectID" => 2, "Title" => "Science",
   "Description" => "Physics, chemistry and biology resources.",
   "ImagePath" => "images/science.jpg", "AltText" => "Science lab equipment",
   "DurationWeeks" => 8, "LevelID" => 2],
  ["SubjectID" => 3, "Title" => "Computer Science",
   "Description" => "HTML, CSS, Python and more.",
   "ImagePath" => "images/coding.jpg", "AltText" => "Code on a laptop screen",
   "DurationWeeks" => 12, "LevelID" => 1],
  ["SubjectID" => 4, "Title" => "English Literature",
   "Description" => "Poetry, novels and essay writing guides.",
   "ImagePath" => "images/english.jpg", "AltText" => "Stack of classic books",
   "DurationWeeks" => 6, "LevelID" => 1],
  ["SubjectID" => 5, "Title" => "Data Analysis",
   "Description" => "Spreadsheets, charts and intro to statistics tools.",
   "ImagePath" => "images/data.jpg", "AltText" => "Charts and graphs on a monitor",
   "DurationWeeks" => 10, "LevelID" => 3]
];

$beginnerCourses = getCoursesByLevel($resources, $levels, "Beginner");
$courseSummaries = getCourseSummaries($resources, $levels);
$totalWeeks      = getTotalWeeks($resources);*/
require_once 'session_config.php'; 
require_once __DIR__ . '/functions.php';
require __DIR__ . '/connect.php';

$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3;

$where  = [];
$params = [];
if ($search !== '') {
    $where[] = 's.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 's.LevelID = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Subject s';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT s.SubjectID, s.Title, s. Description, s.ImagePath, s.AltText, s.DurationWeeks, s.LevelID'
     . $fromSql . $whereSql
     . ' ORDER BY s.SubjectID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Levels for the filter dropdown and the summaries
$levels = $pdo->query('SELECT LevelID, LevelName FROM Level ORDER BY LevelID')->fetchAll();

// All subjects (not just this page) for Beginner Courses and Course at a Glance
$allRows = $pdo->query(
    'SELECT SubjectID, Title, Description, ImagePath, AltText, DurationWeeks, LevelID
     FROM Subject ORDER BY SubjectID DESC'
)->fetchAll();

$beginnerCourses = getCoursesByLevel($allRows, $levels, "Beginner");
$courseSummaries = getCourseSummaries($allRows, $levels);
$totalWeeks      = getTotalWeeks($allRows);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyPoint | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
  <img src="images/logo.jpg" alt="StudyPoint logo" class="logo">
  <div>
    <h1>Study Point</h1>
    <p class="tagline">Learn anything, anytime.</p>
  </div>
  <a href="logout.php" class="logout-link">Logout</a>
</header>
  <nav class="main-nav">
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#subjects">Subjects</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#videos">Videos</a></li>
      <li><a href="#tips">Study Tips</a></li>
      <li><a href="add.php">Add Subjects</a></li>
    </ul>
  </nav>
  <div class="container">
    <main>
     


      <section id="home">
        <h2>Welcome to StudyPoint</h2>
        <p>Free notes, videos and practice material for students.</p>

        <!-- Subjects --> 
      </section>
      <!-- <section id="subjects">
        <h2>Browse Subjects</h2>
        <div class="card-grid">
          <?php foreach ($resources as $resource): ?>
  <article class="card">
    <figure>
      <img src="<?= $resource["ImagePath"] ?>" alt="<?= $resource["AltText"] ?>">
      <figcaption><?= $resource["Title"] ?></figcaption>
    </figure>
    <p><?= $resource["Description"] ?></p>
    <a href="#">Explore</a>
  </article>
<?php endforeach; ?>
        </div>
      </section> !-->

        <section id="subjects">
        <h2>Browse Subjects</h2>

        <form method="get" action="index.php#subjects" class="search-form">
          <input type="search" name="q" placeholder="Search subjects"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach ($levels as $level): ?>
              <option value="<?= (int) $level['LevelID'] ?>"
                <?= $filter === (string) $level['LevelID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($level['LevelName']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php#subjects">Reset</a>
        </form>

<?php if (!$rows): ?>
    <p>No records found.</p>
<?php else: ?>

<div class="card-grid">
<?php foreach ($rows as $row): ?>
    <article class="card">
      <figure>
        <?php if (!empty($row['ImagePath'])): ?>
            <img src="Uploads/<?= rawurlencode($row['ImagePath']) ?>" alt="<?= htmlspecialchars($row['AltText'] ?? $row['Title']) ?>">
        <?php endif; ?>
        <figcaption><?= htmlspecialchars($row['Title']) ?></figcaption>
      </figure>
        <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>
        <a href="#">Explore</a>

        <a href="edit.php?id=<?= (int) $row['SubjectID'] ?>">Edit</a>
        <a href="delete.php?id=<?= (int) $row['SubjectID'] ?>">Delete</a>
    </article>
<?php endforeach; ?>
</div>

<nav class="pagination">
<?php
for ($i = 1; $i <= $totalPages; $i++) {
    $linkParams = ['page' => $i];
    if ($search !== '') {
        $linkParams['q'] = $search;
    }
    if ($filter !== '') {
        $linkParams['filter'] = $filter;
    }
    $url = 'index.php?' . http_build_query($linkParams) . '#subjects';
    $class = $i === $page ? ' class="current"' : '';
    echo '<a href="' . htmlspecialchars($url) . '"' . $class . '>' . $i . '</a> ';
}
?>
</nav>
<?php endif; ?>
</section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $sub): ?>
            <article class="card">
              <figure>
                <img src="Uploads/<?= rawurlencode($sub["ImagePath"]) ?>" alt="<?= $sub["AltText"] ?>">
                <figcaption><?= $sub["Title"] ?></figcaption>
              </figure>
              <p><?= $sub["Description"] ?></p>
              <a href="#">Explore</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="at-a-glance">
        <h2>Course at a Glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>


      <!-- Section 3: Learning resources -->
      <section id="resources">
        <h2>Learning Resources</h2>
        <div class="resource-grid">
         <article class="resource featured">
           <h3>E-Books</h3>
           <p>Downloadable textbooks and reference guides for every subject.</p>
         </article>
         <article class="resource">
          <h3>Past Papers</h3>
          <p>Practise with previous exam questions.</p>
        </article>
        <article class="resource">
          <h3>Practice Quizzes</h3>
          <p>Test yourself with short quizzes.</p>
        </article>
        <article class="resource">
         <h3>Revision Notes</h3>
         <p>Short summaries of key topics.</p>
       </article>
       <article class="resource">
        <h3>Podcasts</h3>
        <p>Learn on the go with audio lessons.</p>
      </article>
    </div>
  </section>

  <!-- Section 4: Multimedia -->
  <section id="videos">
    <h2>Video Lessons</h2>
    <figure>
      <iframe src="https://www.youtube.com/embed/it1rTvBcfRg"
      title="Intro to HTML" allowfullscreen></iframe>
      <figcaption>Intro to HTML: a beginner lesson</figcaption>
    </figure>
  </section>

  <section id="tips">
    <h2>Study Tips</h2>
    <article>
      <h3>The Study-Break-Study Technique</h3>
      <p>Study for 25 minutes, then take a 5-minute break.</p>
    </article>
  </section>

</main>
<aside class="sidebar">
  <section>
    <h3>Announcements</h3>
    <ul>
      <li>New physics notes added</li>
      <li>Exam timetable released</li>
    </ul>
  </section>
  <section>
    <h3>Quick Links</h3>
    <ul>
      <li><a href="#">Library</a></li>
      <li><a href="#">Online Dictionary</a></li>
    </ul>
  </section>
</aside>
</div> 
<footer class="site-footer">
  <div class="footer-col">
    <h4>StudyPoint</h4>
    <p>Free learning resources for every student.</p>
  </div>
  <div class="footer-col">
    <h4>Explore</h4>
    <ul>
      <li><a href="#subjects">Subjects</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#videos">Videos</a></li>
    </ul>
  </div>
  <div class="footer-col">
    <h4>Contact</h4>
    <p><a href="mailto:info@studynest.com">info@studypoint.com</a></p>
  </div>
  <p class="copyright">&copy; 2026 StudyPoint. All rights reserved.</p>
</footer>

</body>
</html>