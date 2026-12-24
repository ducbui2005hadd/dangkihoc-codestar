
<?php
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: users.php');
    exit;
}

$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    http_response_code(403);
    exit('CSRF token không hợp lệ.');
}

$userId = $_POST['user_id'] ?? '';
$action = $_POST['action'] ?? '';

if (!in_array($action, ['lock', 'unlock'], true)) {
    exit('Hành động không hợp lệ.');
}

$file = __DIR__ . '/../data/users.json';
$handle = fopen($file, 'c+');

if (!$handle) {
    exit('Không thể mở dữ liệu tài khoản.');
}

if (!flock($handle, LOCK_EX)) {
    fclose($handle);
    exit('Không thể khóa dữ liệu.');
}

$content = stream_get_contents($handle);
$users = json_decode($content ?: '[]', true);

if (!is_array($users)) {
    flock($handle, LOCK_UN);
    fclose($handle);
    exit('Dữ liệu tài khoản không hợp lệ.');
}

$found = false;

foreach ($users as &$user) {
    if ((string)($user['id'] ?? '') !== (string)$userId) {
        continue;
    }

    if (($user['role'] ?? '') !== 'student') {
        break;
    }

    $user['status'] = $action === 'lock' ? 'locked' : 'active';
    $found = true;
    break;
}
unset($user);

if ($found) {
    rewind($handle);
    ftruncate($handle, 0);
    fwrite(
        $handle,
        json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
    fflush($handle);
}

flock($handle, LOCK_UN);
fclose($handle);

header('Location: users.php');
exit;
