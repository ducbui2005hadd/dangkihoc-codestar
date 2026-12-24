
<?php
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

if (currentUser()['role'] !== 'student') {
    http_response_code(403);
    exit('403 - Access Denied');
}

$error = '';
$success = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        $error = 'Yêu cầu không hợp lệ.';
    } else {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $file = __DIR__ . '/../data/users.json';
        $handle = fopen($file, 'c+');

        if (!$handle || !flock($handle, LOCK_EX)) {
            $error = 'Không thể cập nhật tài khoản.';
        } else {
            $users = json_decode(stream_get_contents($handle), true) ?? [];
            $updated = false;

            foreach ($users as &$user) {
                if (
                    (string)($user['id'] ?? '') !==
                    (string)currentUser()['id']
                ) {
                    continue;
                }

                if (!password_verify($currentPassword, $user['password'])) {
                    $error = 'Mật khẩu hiện tại không chính xác.';
                } elseif (strlen($newPassword) < 8) {
                    $error = 'Mật khẩu mới phải có ít nhất 8 ký tự.';
                } elseif ($newPassword !== $confirmPassword) {
                    $error = 'Mật khẩu xác nhận không khớp.';
                } else {
                    $user['password'] = password_hash(
                        $newPassword,
                        PASSWORD_DEFAULT
                    );
                    $updated = true;
                }

                break;
            }
            unset($user);

            if ($updated) {
                rewind($handle);
                ftruncate($handle, 0);
                fwrite(
                    $handle,
                    json_encode(
                        $users,
                        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
                    )
                );
                fflush($handle);
                $success = 'Đổi mật khẩu thành công!';
            } elseif ($error === '') {
                $error = 'Không tìm thấy tài khoản.';
            }

            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đổi mật khẩu - Codestar</title>
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>

<div class="container auth-container">
    <div class="card auth-card">
        <h1>ĐỔI MẬT KHẨU</h1>

        <?php if ($error): ?>
            <p style="color: #ff6b6b;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p style="color: #4ade80;">
                <?= htmlspecialchars($success) ?>
            </p>
        <?php endif; ?>

        <form method="POST">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <label>Mật khẩu hiện tại</label>
            <input type="password" name="current_password" required>

            <label>Mật khẩu mới</label>
            <input type="password" name="new_password" minlength="8" required>

            <label>Xác nhận mật khẩu mới</label>
            <input type="password" name="confirm_password" minlength="8" required>

            <button type="submit">Đổi mật khẩu</button>
        </form>

        <p>
            <a href="dashboard.php">Quay lại trang học viên</a>
        </p>
    </div>
</div>

</body>
</html>
