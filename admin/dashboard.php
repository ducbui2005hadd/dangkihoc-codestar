
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$registrations = readRegistrations();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $registrations = array_filter($registrations, function ($item) use ($search) {
        return stripos($item['fullname'] ?? '', $search) !== false
            || stripos($item['email'] ?? '', $search) !== false
            || stripos($item['phone'] ?? '', $search) !== false
            || stripos($item['course'] ?? '', $search) !== false;
    });
}

// Đếm học viên duy nhất
$students = [];

foreach ($registrations as $item) {
    if (!empty($item['email'])) {
        $students[$item['email']] = true;
    }
}

$totalStudents = count($students);
$totalRegistrations = count($registrations);

// Thống kê khóa học
$courseStats = [];

foreach ($registrations as $item) {
    $course = $item['course'] ?? 'Chưa xác định';

    if (!isset($courseStats[$course])) {
        $courseStats[$course] = 0;
    }

    $courseStats[$course]++;
}

$totalCourses = count($courseStats);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Codestar</title>
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>

<div class="container admin-dashboard">

    <div class="admin-header">
        <div>
            <h1>CODESTAR ADMIN</h1>
            <p>Xin chào, <?= e(currentUser()['username']) ?></p>
            <p>Hệ thống quản lý học viên Codestar Academy</p>
        </div>

        <a href="../logout.php" class="logout-btn">Đăng xuất</a>
    </div>

    <h2 class="admin-section-title">Tổng quan hệ thống</h2>

    <div class="admin-navigation">
        <a href="dashboard.php" class="admin-nav-btn">
            Quản lý đăng ký
        </a>

        <a href="users.php" class="admin-nav-btn">
            Quản lý tài khoản
        </a>
    </div>

    <div class="admin-stats">

        <div class="stat-card">
            <p>Tổng đơn đăng ký</p>
            <h2><?= $totalRegistrations ?></h2>
        </div>

        <div class="stat-card">
            <p>Tổng học viên</p>
            <h2><?= $totalStudents ?></h2>
        </div>

        <div class="stat-card">
            <p>Tổng khóa học</p>
            <h2><?= $totalCourses ?></h2>
        </div>

    </div>

    <div class="card admin-card">

        <h2>Thống kê khóa học</h2>

        <?php if (!empty($courseStats)): ?>

            <div class="course-stat-list">
                <?php foreach ($courseStats as $course => $count): ?>
                    <div class="course-stat-item">
                        <span><?= e($course) ?></span>
                        <strong><?= $count ?> lượt đăng ký</strong>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>

            <p>Chưa có dữ liệu khóa học.</p>

        <?php endif; ?>

    </div>

    <div class="card admin-card">

        <h2>Quản lý đăng ký học viên</h2>

        <form method="GET" class="search-form">
        <input
            type="text"
            name="search"
            placeholder="Tìm theo tên, email, số điện thoại hoặc khóa học..."
            value="<?= e($search) ?>"
        >

        <button type="submit" class="search-btn">Tìm kiếm</button>

            <?php if ($search !== ''): ?>
        <a href="dashboard.php" class="clear-search">Xóa tìm kiếm</a>
            <?php endif; ?>
        </form>


        <?php if (!empty($registrations)): ?>

            <div class="table-wrapper">
                <table width="100%">
                    <thead>
                        <tr>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Điện thoại</th>
                            <th>Khóa học</th>
                            <th>Thời gian</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($registrations as $item): ?>
                            <tr>
                                <td><?= e($item['fullname'] ?? '') ?></td>
                                <td><?= e($item['email'] ?? '') ?></td>
                                <td><?= e($item['phone'] ?? '') ?></td>
                                <td><?= e($item['course'] ?? '') ?></td>
                                <td><?= e($item['created_at'] ?? '') ?></td>
                                <td>
                                    <form method="POST"
                                        action="delete-registration.php"
                                        onsubmit="return confirm('Bro có chắc chắn muốn xóa đơn đăng ký này không?');">
                                    <input type="hidden" name="csrf_token"
                                        value="<?= e($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="id"
                                        value="<?= e($item['id']) ?>">

                                <button type="submit" class="delete-btn">
                                Xóa
                                </button>
    </form>
</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>

            <p>Chưa có đơn đăng ký.</p>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
