<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$levels = getLevels($pdo);

$validLevelIds = array_map(
    static fn($level) => (string)$level['LevelID'],
    $levels
);

if ($filter !== '' && !in_array($filter, $validLevelIds, true)) {
    $filter = '';
}

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'm.LevelID = :filter';
    $params['filter'] = (int)$filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare(
    'SELECT COUNT(*) FROM courses m' . $whereSql
);
$count->execute($params);

$totalRecords = (int)$count->fetchColumn();

$totalPages = max(1, (int)ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.Title, m.Description, m.ImageURL,
               m.LevelID, l.LevelName
        FROM courses m
        LEFT JOIN levels l ON m.LevelID = l.LevelID'
        . $whereSql .
        ' ORDER BY m.CourseID DESC
          LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$courses = $stmt->fetchAll();

$totalLevels = count($levels);

$allCountStmt = $pdo->prepare(
    'SELECT COUNT(*) FROM courses'
);
$allCountStmt->execute();

$availableCourses = (int)$allCountStmt->fetchColumn();

$defaultHeroImage = 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTjrIvVHH8m5cediqgJTy6ymzucMA36DWgtSYtdfD4edLoK8GJZ_QOTfRks&s=10';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learnora | Learn Today. Lead Tomorrow.</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="nav-container">

        <a href="index.php" class="logo">Learn<span>ora.</span></a>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>

        <a href="#courses" class="header-btn">Start Learning</a>

    </div>
</header>

<main>

    <section class="hero" id="home">
        <div class="hero-content">

            <div class="hero-text">
                <p class="eyebrow">YOUR JOURNEY STARTS HERE</p>

                <h1>Learn Today.<br>
                    <span>Lead Tomorrow.</span>
                </h1>

                <p>
                    Explore exciting courses, discover helpful resources
                    and build skills that prepare you for the future.
                </p>

                <a href="#courses" class="primary-btn">
                    Explore Courses →
                </a>
            </div>

            <div class="hero-image">
                <img src="<?= e($defaultHeroImage) ?>"
                     alt="Student learning">
            </div>

        </div>
    </section>

    <section class="stats">

        <div class="stat-item">
            <h2>24/7</h2>
            <p>Learn Anytime</p>
        </div>

        <div class="stat-item">
            <h2><?= sprintf('%02d', $totalLevels) ?></h2>
            <p>Learning Topics</p>
        </div>

        <div class="stat-item">
            <h2><?= $availableCourses ?></h2>
            <p>Available Courses</p>
        </div>

    </section>

    <section class="courses-section" id="courses">

        <div class="section-heading">
            <p class="eyebrow">EXPLORE AND GROW</p>
            <h2>Discover Our Courses</h2>
            <p>
                Choose a subject and take the next step in your learning journey.
            </p>
        </div>

        <div class="course-toolbar">
            <h3>Available Courses</h3>
            <a href="add.php" class="primary-btn small-btn">
                + Add Course
            </a>
        </div>

        <form class="search-form" method="get" action="index.php">

            <input type="search"
                   name="q"
                   placeholder="Search courses"
                   value="<?= e($search) ?>">

            <select name="filter" aria-label="Filter by learning level">

                <option value="">All Levels</option>

                <?php foreach ($levels as $level): ?>

                    <option value="<?= (int)$level['LevelID'] ?>"
                        <?= $filter === (string)$level['LevelID'] ? 'selected' : '' ?>>

                        <?= e($level['LevelName']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit" class="primary-btn small-btn">
                Search
            </button>

            <a href="index.php" class="reset-link">Reset</a>

        </form>

        <div class="courses-grid">

            <?php if (!$courses): ?>
                <p class="empty-message">No records found.</p>
            <?php endif; ?>

            <?php foreach ($courses as $course): ?>

                <article class="course-card">

                    <?php if (!empty($course['ImageURL'])): ?>

                        <img class="course-image"
                             src="uploads/<?= rawurlencode(basename($course['ImageURL'])) ?>"
                             alt="<?= e($course['Title']) ?>">

                    <?php else: ?>

                        <img class="course-image"
                             src="<?= e($defaultHeroImage) ?>"
                             alt="Course image">

                    <?php endif; ?>

                    <div class="course-body">

                        <span class="course-level">
                            <?= e($course['LevelName'] ?? 'All Levels') ?>
                        </span>

                        <h3><?= e($course['Title']) ?></h3>

                        <p class="course-description">
                            <?= e($course['Description'] ?? '') ?>
                        </p>

                        <div class="course-bottom">

                            <span>
                                <?= e($course['LevelName'] ?? '') ?>
                            </span>

                            <a href="#about">Explore Topic →</a>

                        </div>

                        <div class="course-actions">

                            <a class="edit-btn"
                               href="edit.php?id=<?= (int)$course['CourseID'] ?>">
                                Edit
                            </a>

                            <a class="delete-link"
                               href="delete.php?id=<?= (int)$course['CourseID'] ?>">
                                Delete
                            </a>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <?php if ($totalPages > 1): ?>

            <nav class="pagination" aria-label="Course pages">

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <?php

                    $linkParams = ['page' => $i];

                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }

                    if ($filter !== '') {
                        $linkParams['filter'] = $filter;
                    }

                    $url = 'index.php?' . http_build_query($linkParams);

                    ?>

                    <a class="<?= $i === $page ? 'active' : '' ?>"
                       href="<?= e($url) ?>">
                        <?= $i ?>
                    </a>

                <?php endfor; ?>

            </nav>

        <?php endif; ?>

    </section>

    <section class="glance-section" id="media">

        <div class="glance-content">

            <p class="eyebrow">YOUR LEARNING PLAN</p>

            <h2>Course at a Glance</h2>

            <p>
                Get a quick look at the courses available on Learnora.
            </p>

            <ul>

                <?php

                $overviewStmt = $pdo->prepare(
                    'SELECT c.Title, l.LevelName
                     FROM courses c
                     LEFT JOIN levels l ON c.LevelID = l.LevelID
                     ORDER BY c.CourseID'
                );

                $overviewStmt->execute();

                $overviewCourses = $overviewStmt->fetchAll();

                ?>

                <?php foreach ($overviewCourses as $item): ?>

                    <li>
                        <?= e($item['Title']) ?>

                        <?php if (!empty($item['LevelName'])): ?>
                            (<?= e($item['LevelName']) ?>)
                        <?php endif; ?>

                    </li>

                <?php endforeach; ?>

            </ul>

        </div>

    </section>

    <section class="resources-section" id="resources">

        <div class="section-heading">
            <p class="eyebrow">KEEP EXPLORING</p>
            <h2>Learning Resources</h2>
            <p>
                Useful websites to help you learn beyond the classroom.
            </p>
        </div>

        <div class="resource-list">

            <div class="resource-item">
                <h3>HTML &amp; CSS Notes</h3>
                <p>Learn the basics of building websites.</p>
                <a href="https://www.w3schools.com/html/"
                   target="_blank" rel="noopener">
                    Open Resource →
                </a>
            </div>

            <div class="resource-item">
                <h3>Study Skills Guide</h3>
                <p>Discover ways to improve your learning habits.</p>
                <a href="https://www.khanacademy.org/"
                   target="_blank" rel="noopener">
                    Open Resource →
                </a>
            </div>

            <div class="resource-item">
                <h3>Computer Science</h3>
                <p>Explore computing lessons and activities.</p>
                <a href="https://www.computerscience.org/"
                   target="_blank" rel="noopener">
                    Open Resource →
                </a>
            </div>

        </div>

    </section>

    <section class="about-section" id="about">

        <p class="eyebrow">ABOUT LEARNORA</p>

        <h2>A Better Way to Learn</h2>

        <p>
            Learnora is a student learning platform designed to bring
            courses, study materials and educational resources together
            in one place.
        </p>

        <p>Stay curious. Keep learning. Keep growing.</p>

        <a href="#courses" class="primary-btn small-btn">
            Start Exploring →
        </a>

    </section>

    <section class="useful-websites">

        <h3>Useful Websites</h3>

        <div>
            <a href="https://www.khanacademy.org/"
               target="_blank" rel="noopener">Khan Academy</a>

            <a href="https://www.w3schools.com/"
               target="_blank" rel="noopener">W3Schools</a>

            <a href="https://www.coursera.org/"
               target="_blank" rel="noopener">Coursera</a>
        </div>

    </section>

</main>

<footer class="footer">

    <a href="index.php" class="logo">Learn<span>ora.</span></a>

    <p>
        © <?= date('Y') ?> Learnora. Created by Shlok Ghimire.
    </p>

</footer>

</body>
</html>