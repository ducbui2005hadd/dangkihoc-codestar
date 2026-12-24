
<?php
session_start();

require_once __DIR__ . '/includes/functions.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Kiểm tra CSRF
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $errors[] = 'Yêu cầu không hợp lệ. Vui lòng tải lại trang.';
    }

    // 2. Lấy dữ liệu
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $course = $_POST['course'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

        if (strlen($password) < 8) {
        $errors[] = 'Mật khẩu phải có ít nhất 8 ký tự.';
        }

        if ($password !== $confirmPassword) {
        $errors[] = 'Mật khẩu xác nhận không khớp.';
        }

    // 3. Kiểm tra dữ liệu
    if ($fullname === '' || mb_strlen($fullname) > 100) {
        $errors[] = 'Họ tên không hợp lệ.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }

    if (!preg_match('/^[0-9]{10,11}$/', $phone)) {
        $errors[] = 'Số điện thoại phải có 10-11 chữ số.';
    }

    $allowedCourses = ['PHP', 'Java', 'Python', 'JavaScript'];

    if (!in_array($course, $allowedCourses, true)) {
        $errors[] = 'Khóa học không hợp lệ.';
    }

    // 4. Kiểm tra file upload
    $imagePath = '';

    if (
        !isset($_FILES['student_image']) ||
        $_FILES['student_image']['error'] !== UPLOAD_ERR_OK
    ) {
        $errors[] = 'Vui lòng tải ảnh lên hợp lệ.';
    } else {
        $file = $_FILES['student_image'];

        if ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Ảnh không được vượt quá 2MB.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mime])) {
                $errors[] = 'Chỉ chấp nhận JPG, PNG hoặc WEBP.';
            } else {
                $imageName = bin2hex(random_bytes(16))
                    . '.' . $allowedTypes[$mime];

                $uploadDir = __DIR__ . '/uploads/';

                if (!is_dir($uploadDir) ||
                    !is_writable($uploadDir)) {
                    $errors[] = 'Thư mục upload không khả dụng.';
                } elseif (
                    !move_uploaded_file(
                        $file['tmp_name'],
                        $uploadDir . $imageName
                    )
                ) {
                    $errors[] = 'Không thể lưu ảnh.';
                } else {
                    $imagePath = 'uploads/' . $imageName;
                }
            }
        }
    }

    // 5. Lưu thông tin
    if (empty($errors)) {

        $studentUser = [
            'id' => bin2hex(random_bytes(8)),
            'username' => $email,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'student'
        ];


        $registration = [
            'id' => bin2hex(random_bytes(8)),
            'fullname' => $fullname,
            'email' => $email,
            'phone' => $phone,
            'course' => $course,
            'image' => $imagePath,
            'username' => $email,
            'created_at' => date('Y-m-d H:i:s')
        ];

        if (saveUser($studentUser) && saveRegistration($registration)) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            $_SESSION['success'] =
                'Đăng ký thành công! Thông tin đã được lưu.';

            header('Location: register.php');
            exit;
        }

        $errors[] = 'Không thể lưu dữ liệu. Vui lòng thử lại.';

        if ($imagePath !== '') {
            @unlink(__DIR__ . '/' . $imagePath);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký học - Codestar</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>CODESTAR ACADEMY</h1>
        <p>Đăng ký khóa học lập trình</p>
    </div>

    <div class="card">

        <h2>Thông tin đăng ký</h2>

        <?php if (!empty($_SESSION['success'])): ?>
            <p style="color: #4ade80; margin-bottom: 20px;">
                <?= e($_SESSION['success']) ?>
            </p>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php foreach ($errors as $error): ?>
            <p style="color: #f87171; margin-bottom: 12px;">
                <?= e($error) ?>
            </p>
        <?php endforeach; ?>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="csrf_token"
                value="<?= e($_SESSION['csrf_token']) ?>">

            <div class="form-group">
                <label>Họ và tên</label>
                <input type="text" name="fullname"
                    maxlength="100" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password"
                minlength="8" required>
            </div>

            <div class="form-group">
                <label>Xác nhận mật khẩu</label>
                <input type="password" name="confirm_password"
                minlength="8" required>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="tel" name="phone" required>
            </div>

            <div class="form-group">
                <label>Khóa học</label>
                <select name="course" required>
                    <option value="">-- Chọn khóa học --</option>
                    <option value="PHP">PHP Web Development</option>
                    <option value="Java">Java Programming</option>
                    <option value="Python">Python Programming</option>
                    <option value="JavaScript">JavaScript Development</option>
                </select>
            </div>

            <div class="form-group">
                <label>Ảnh CCCD / Thẻ sinh viên</label>
                <input type="file" name="student_image"
                    accept=".jpg,.jpeg,.png,.webp" required>
            </div>

            <button type="submit" class="btn">
                GỬI ĐĂNG KÝ
            </button>

        </form>

        <div class="links">
            <a href="index.php">← Quay lại trang chủ</a>
        </div>

    </div>
</div>

</body>
</html>
