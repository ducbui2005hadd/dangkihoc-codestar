
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$user = currentUser();
$registrations = readRegistrations();

$myRegistrations = array_filter(
    $registrations,
    function ($item) use ($user) {
        return isset($item['email']) &&
               $item['email'] === ($user['email'] ?? '');
    }
);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khu vực học viên - Codestar Academy</title>
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>

<div class="container dashboard">

    <div class="dashboard-header">
        <div>
            <h1>Khu vực học viên</h1>
            <p>Chào mừng bạn đến với Codestar Academy!</p>
        </div>

        <div class="dashboard-actions">
            <a class="logout-btn" href="change-password.php">Đổi mật khẩu</a>
            <a class="logout-btn" href="../logout.php">Đăng xuất</a>
        </div>
    </div>

    <div class="welcome-card">
        <h2>Xin chào, <?= e($user['username']) ?></h2>
        <p>Đây là khu vực quản lý thông tin khóa học của bạn.</p>
    </div>

    <h2 class="section-title">Khóa học đã đăng ký</h2>

    <?php if (empty($myRegistrations)): ?>

        <div class="card empty-card">
            <p>Bạn chưa có thông tin đăng ký khóa học.</p>
            <a class="btn" href="../register.php">Đăng ký khóa học</a>
        </div>

    <?php else: ?>

        <?php foreach ($myRegistrations as $item): ?>
            <div class="card course-card">

                <h3><?= e($item['course']) ?></h3>

                <p><strong>Họ tên:</strong> <?= e($item['fullname']) ?></p>
                <p><strong>Email:</strong> <?= e($item['email']) ?></p>
                <p><strong>Số điện thoại:</strong> <?= e($item['phone']) ?></p>
                <p><strong>Ngày đăng ký:</strong> <?= e($item['created_at']) ?></p>

                <?php if (!empty($item['image'])): ?>
                    <div class="student-image">
                        <img src="../<?= e($item['image']) ?>" alt="Ảnh học viên">
                    </div>
                <?php endif; ?>

            </div>
        <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>
</html>
