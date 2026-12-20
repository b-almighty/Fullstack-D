<?php
require_once "functions.php";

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
$totalWeeks      = getTotalWeeks($resources);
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
  </header>
  <nav class="main-nav">
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#subjects">Subjects</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#videos">Videos</a></li>
      <li><a href="#tips">Study Tips</a></li>
    </ul>
  </nav>
  <div class="container">
    <main>

      <section id="home">
        <h2>Welcome to StudyPoint</h2>
        <p>Free notes, videos and practice material for students.</p>

        <!-- Subjects --> 
      </section>
      <section id="subjects">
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
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $sub): ?>
            <article class="card">
              <figure>
                <img src="<?= $sub["ImagePath"] ?>" alt="<?= $sub["AltText"] ?>">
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