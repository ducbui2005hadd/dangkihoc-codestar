<?php

use App\Repositories\JsonStudentRepository;

session_start();

require_once __DIR__ . '/src/bootstrap.php';
require_once __DIR__ . '/includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $repository = new JsonStudentRepository();
    $users = $repository->findAll();

    foreach ($users as $user) {

        if (
            $user->getUsername() === $username &&
            password_verify($password, $user->getPassword())
        ) {

            if (
                $user->getRole() === 'student' &&
                $user->getStatus() === 'locked'
            ) {
                $error = 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ Admin.';
                break;
            }

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => $user->getId(),
                'username' => $user->getUsername(),
                'email' => $user->getEmail() ?: null,
                'role' => $user->getRole()
            ];

            if ($user->getRole() === 'admin') {
                header('Location: admin/dashboard.php');
            } else {
                header('Location: student/dashboard.php');
            }

            exit;
        }
    }

    if ($error === '') {
        $error = 'Tên đăng nhập hoặc mật khẩu không chính xác.';
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Codestar</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>CODESTAR ACADEMY</h1>
        <p>Đăng nhập hệ thống</p>
    </div>

    <div class="card">

        <h2>Đăng nhập</h2>

        <?php if ($error): ?>
            <p style="color:#f87171;margin-bottom:15px;">
                <?= e($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Tên đăng nhập</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" required>
            </div>

            <button class="btn" type="submit">
                ĐĂNG NHẬP
            </button>

        </form>

        <div class="links">
            <a href="index.php">← Trang chủ</a>
        </div>

    </div>
</div>

</body>
</html>
