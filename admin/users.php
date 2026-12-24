
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$file = __DIR__ . '/../data/users.json';
$users = [];

if (file_exists($file)) {
    $users = json_decode(file_get_contents($file), true) ?? [];
}

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $users = array_filter($users, function ($user) use ($search) {
        return stripos($user['username'] ?? '', $search) !== false
            || stripos($user['email'] ?? '', $search) !== false;
    });
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý tài khoản - Codestar</title>
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>

<div class="container admin-dashboard">

    <div class="admin-header">
        <div>
            <h1>QUẢN LÝ TÀI KHOẢN</h1>
            <p>Danh sách tài khoản Codestar Academy</p>
        </div>

        <a href="dashboard.php" class="logout-btn">Quay lại Admin</a>
    </div>

    <div class="card admin-card">

        <h2>Danh sách tài khoản</h2>

        <form method="GET" class="search-form">
            <input
                type="text"
                name="search"
                placeholder="Tìm theo email hoặc username..."
                value="<?= e($search) ?>"
            >

            <button type="submit" class="search-btn">Tìm kiếm</button>

            <a href="users.php" class="clear-search">Xóa tìm kiếm</a>
        </form>

        <div class="table-wrapper">
            <table width="100%">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($users)): ?>

                        <?php foreach ($users as $account): ?>
                            <?php
                                $isStudent = ($account['role'] ?? '') === 'student';
                                $isLocked = ($account['status'] ?? 'active') === 'locked';
                            ?>

                            <tr>
                                <td><?= e($account['username'] ?? '') ?></td>

                                <td><?= e($account['email'] ?? '—') ?></td>

                                <td>
                                    <?= ($account['role'] ?? '') === 'admin'
                                        ? 'Admin'
                                        : 'Học viên' ?>
                                </td>

                                <td>
                                    <?php if ($isLocked): ?>
                                        <span>Đã khóa</span>
                                    <?php else: ?>
                                        <span>Hoạt động</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ($isStudent): ?>
                                        <form
                                            method="POST"
                                            action="toggle-user-status.php"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn <?= $isLocked ? 'mở khóa' : 'khóa' ?> tài khoản này?');"
                                        >
                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e($_SESSION['csrf_token']) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="user_id"
                                                value="<?= e($account['id'] ?? '') ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="<?= $isLocked ? 'unlock' : 'lock' ?>"
                                            >

                                            <button type="submit" class="search-btn">
                                                <?= $isLocked ? 'Mở khóa' : 'Khóa tài khoản' ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span>Không thể khóa Admin</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5">Không tìm thấy tài khoản.</td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>
