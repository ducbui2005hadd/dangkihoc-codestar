
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

if (
    !isset($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])
) {
    exit('Yêu cầu không hợp lệ.');
}

$id = $_POST['id'] ?? '';

$registrations = readRegistrations();

$registrations = array_values(array_filter(
    $registrations,
    fn($item) => ($item['id'] ?? '') !== $id
));

$file = __DIR__ . '/../data/registrations.json';

file_put_contents(
    $file,
    json_encode($registrations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);

header('Location: dashboard.php?deleted=1');
exit;
