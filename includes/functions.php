
<?php

// Chuyển dữ liệu thành chuỗi an toàn khi hiển thị
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Đọc dữ liệu JSON
function readRegistrations() {
    $file = __DIR__ . '/../data/registrations.json';

    if (!file_exists($file)) {
        return [];
    }

    $fp = fopen($file, 'c+');

    if (!$fp) {
        return [];
    }

    flock($fp, LOCK_SH);

    rewind($fp);
    $content = stream_get_contents($fp);

    flock($fp, LOCK_UN);
    fclose($fp);

    $data = json_decode($content, true);

    return is_array($data) ? $data : [];
}

// Ghi dữ liệu JSON có khóa file
function saveRegistration($registration) {
    $file = __DIR__ . '/../data/registrations.json';

    $fp = fopen($file, 'c+');

    if (!$fp) {
        return false;
    }

    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return false;
    }

    rewind($fp);

    $content = stream_get_contents($fp);
    $data = json_decode($content, true);

    if (!is_array($data)) {
        $data = [];
    }

    $data[] = $registration;

    $json = json_encode(
        $data,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    if ($json === false) {
        flock($fp, LOCK_UN);
        fclose($fp);
        return false;
    }

    rewind($fp);
    ftruncate($fp, 0);

    $written = fwrite($fp, $json);

    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    return $written !== false;
}

function saveUser($newUser)
{
    $file = __DIR__ . '/../data/users.json';

    $handle = fopen($file, 'c+');

    if (!$handle) {
        return false;
    }

    if (!flock($handle, LOCK_EX)) {
        fclose($handle);
        return false;
    }

    $content = stream_get_contents($handle);
    $users = json_decode($content ?: '[]', true);

    if (!is_array($users)) {
        flock($handle, LOCK_UN);
        fclose($handle);
        return false;
    }

    // Kiểm tra email đã được đăng ký chưa
    foreach ($users as $user) {
        if (
            isset($user['email']) &&
            strtolower($user['email']) === strtolower($newUser['email'])
        ) {
            flock($handle, LOCK_UN);
            fclose($handle);
            return false;
        }
    }

    $users[] = $newUser;

    $json = json_encode(
        $users,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    rewind($handle);
    ftruncate($handle, 0);

    $result = fwrite($handle, $json) !== false;
    fflush($handle);

    flock($handle, LOCK_UN);
    fclose($handle);

    return $result;
}
