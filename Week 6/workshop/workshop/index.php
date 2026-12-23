<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';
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

$overviewStmt = $pdo->prepare(
    'SELECT c.Title, l.LevelName
    FROM courses c
    LEFT JOIN levels l ON c.LevelID = l.LevelID
    ORDER BY c.CourseID'
);

$overviewStmt->execute();

$overviewCourses = $overviewStmt->fetchAll();

// Pagination links keep the search and filter
$pageLinks = [];
for ($i = 1; $i <= $totalPages; $i++) {
    $linkParams = ['page' => $i];
    if ($search !== '') {
        $linkParams['q'] = $search;
    }
    if ($filter !== '') {
        $linkParams['filter'] = $filter;
    }
    $pageLinks[$i] = 'index.php?' . http_build_query($linkParams);
}

echo $blade->run('home', compact(
    'search', 'filter', 'levels', 'courses', 'page', 'totalPages', 'pageLinks',
    'totalLevels', 'availableCourses', 'overviewCourses', 'defaultHeroImage'
));
