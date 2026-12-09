
<?php
require_once "connect.php";
require_once "functions.php";

$stmt = $pdo->prepare(
    'SELECT c.*, l.LevelName
     FROM courses c
     LEFT JOIN levels l ON c.LevelID = l.LevelID
     ORDER BY c.CourseID'
);

$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Shlok Ghimire">
    <title>Learnora | Learn Something New</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <a href="#home" class="logo">Learn<span>ora.</span></a>
    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#media">Media</a>
        <a href="#about">About</a>
    </nav>
    <a href="add.php" class="header-btn">Add Course +</a>
</header>
<main>
    <section class="hero" id="home">
        <div class="hero-content">
            <span class="tag">YOUR JOURNEY STARTS HERE</span>
            <h1>Learn Today.<br><span>Lead Tomorrow.</span></h1>
            <p>Explore exciting courses, discover new subjects and build skills that prepare you for the future.</p>
            <a href="#courses" class="btn">Explore Courses →</a>
        </div>
        <div class="hero-image">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRFeXedUnKzuEoZH_HGuY9kgyhE1Akx4p7JKCTvDq8nhw&s=10" alt="Books in a library">
        </div>
    </section>

    <section class="stats">
        <div>
            <h2>24/7</h2>
            <p>Learn Anytime</p>
        </div>
        <div>
            <h2>03</h2>
            <p>Learning Topics</p>
        </div>
        <div>
            <h2><?= count($courses) ?></h2>
            <p>Available Courses</p>
        </div>
    </section>

    <section class="section" id="courses">
        <div class="section-heading">
            <span class="tag">EXPLORE AND GROW</span>
            <h2>Discover Our Courses</h2>
            <p>Choose a subject and take the next step in your learning journey.</p>
            <a href="add.php" class="btn">+ Add New Course</a>
        </div>

        <div class="courses-grid">
            <?php if (!empty($courses)): ?>
                <?php foreach ($courses as $row): ?>
                    <div class="card">
                        <img src="<?= htmlspecialchars($row['ImageURL'] ?? 'images/default-image.jpg') ?>" alt="<?= htmlspecialchars($row['Title']) ?>" class="card-img">
                        <div class="card-body">
                            <h3 class="card-title"><?= htmlspecialchars($row['Title']) ?></h3>
                            <p class="card-text"><?= htmlspecialchars($row['LevelName'] ?? 'All Levels') ?></p>
                            <div class="course-actions">
                                <a href="edit.php?id=<?= (int) $row['CourseID'] ?>" class="btn">Edit</a>
                                <form action="delete.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this course?');">
                                    <input type="hidden" name="id" value="<?= (int) $row['CourseID'] ?>">
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-courses">No courses are available at the moment.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="section" id="media">
        <div class="section-heading">
            <span class="tag">LEARN AND EXPLORE</span>
            <h2>Learning Media</h2>
            <p>Discover more ways to learn and grow.</p>
        </div>
    </section>

    <section class="overview">
        <div class="overview-heading">
            <span class="tag">YOUR LEARNING PLAN</span>
            <h2>Course at a Glance</h2>
            <p>Get a quick look at the courses available on Learnora.</p>
        </div>
        <div class="overview-content">
            <ul>
                <?php foreach ($courses as $course): ?>
                    <li>
                        <span><?= htmlspecialchars($course['Title']) ?></span>
                        <span><?= htmlspecialchars($course['LevelName'] ?? 'All Levels') ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="total-time">
                <span>Total Available Courses</span>
                <strong><?= count($courses) ?> Courses</strong>
            </div>
        </div>
    </section>

    <section class="about" id="about">
        <span class="tag">ABOUT LEARNORA</span>
        <h2>A Better Way to Learn</h2>
        <p>Learnora is a student learning platform designed to bring courses and educational opportunities together in one place.</p>
        <p>Stay curious. Keep learning. Keep growing.</p>
        <a href="#courses" class="btn">Start Exploring →</a>
    </section>
</main>

<footer>
    <a href="#home" class="logo">Learn<span>ora.</span></a>
    <p>© 2026 Learnora. Keep learning and growing.</p>
    <p>Designed & Developed by Shlok Ghimire</p>
</footer>
</body>
</html>
