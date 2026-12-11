<?php
require_once 'connect.php';
require_once 'functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(c.Title LIKE :search OR c.Description LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    if (filter_var($filter, FILTER_VALIDATE_INT) !== false) {
        $where[] = 'c.LevelID = :filter';
        $params['filter'] = (int)$filter;
    } else {
        $filter = '';
    }
}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

$count = $pdo->prepare(
    'SELECT COUNT(*) FROM courses c' . $whereSql
);
$count->execute($params);

$totalRecords = (int)$count->fetchColumn();
$totalPages = max(1, (int)ceil($totalRecords / $perPage));

$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.*, l.LevelName
        FROM courses c
        LEFT JOIN levels l ON c.LevelID = l.LevelID'
        . $whereSql .
        ' ORDER BY c.CourseID DESC
          LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

$levelStmt = $pdo->query(
    'SELECT LevelID, LevelName FROM levels ORDER BY LevelID'
);
$levels = $levelStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learnora | Learn Something New</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <a href="index.php" class="logo">Learnora</a>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#about">About</a>
    </nav>

    <a href="add.php" class="header-btn">Add Course</a>
</header>

<section class="hero" id="home">
    <div class="hero-content">
        <h1>Learn Something New Every Day</h1>
        <p>
            Explore courses, develop new skills and take the next step
            in your learning journey with Learnora.
        </p>
        <a href="#courses" class="btn">Explore Courses</a>
    </div>
</section>

<section class="courses" id="courses">
    <div class="section-heading">
        <h2>Our Courses</h2>
        <p>Discover courses and start learning today.</p>
    </div>

    <form method="GET" action="index.php" class="course-search">
        <input
            type="search"
            name="q"
            placeholder="Search courses..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <select name="filter">
            <option value="">All Levels</option>

            <?php foreach ($levels as $level): ?>
                <option
                    value="<?= (int)$level['LevelID'] ?>"
                    <?= $filter == $level['LevelID'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($level['LevelName']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn">Search</button>
        <a href="index.php" class="btn reset-btn">Reset</a>
    </form>

    <div class="courses-grid">
        <?php if ($courses): ?>

            <?php foreach ($courses as $row): ?>
                <article class="card">

                    <?php if (!empty($row['ImageURL'])): ?>
                        <img
                            src="uploads/<?= htmlspecialchars($row['ImageURL']) ?>"
                            alt="<?= htmlspecialchars($row['Title']) ?>"
                            class="card-img"
                        >
                    <?php else: ?>
                        <div class="image-placeholder">
                            No Image Available
                        </div>
                    <?php endif; ?>

                    <div class="card-body">
                        <h3 class="card-title">
                            <?= htmlspecialchars($row['Title']) ?>
                        </h3>

                        <p class="card-level">
                            <?= htmlspecialchars($row['LevelName'] ?? 'No Level') ?>
                        </p>

                        <p class="card-text">
                            <?= htmlspecialchars($row['Description']) ?>
                        </p>

                        <p class="card-duration">
                            Duration:
                            <?= htmlspecialchars(formatDuration($row['DurationWeeks'])) ?>
                        </p>

                        <div class="course-actions">
                            <a
                                href="edit.php?id=<?= (int)$row['CourseID'] ?>"
                                class="btn"
                            >
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="delete.php"
                                onsubmit="return confirm('Are you sure you want to delete this course?');"
                            >
                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int)$row['CourseID'] ?>"
                                >
                                <button type="submit" class="delete-btn">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>

        <?php else: ?>
            <p class="no-courses">No courses found.</p>
        <?php endif; ?>
    </div>

    <div class="pagination">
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

            <a
                href="<?= htmlspecialchars($url) ?>"
                class="<?= $page == $i ? 'active' : '' ?>"
            >
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>

    <div class="add-course-bottom">
        <a href="add.php" class="btn">Add New Course</a>
    </div>
</section>

<section class="about" id="about">
    <h2>About Learnora</h2>
    <p>
        Learnora is a learning platform designed to help learners
        explore courses and develop useful skills.
    </p>
</section>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> Learnora. All rights reserved.</p>
    <p>Created by Shlok Ghimire</p>
</footer>

</body>
</html>