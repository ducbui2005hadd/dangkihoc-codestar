# Codestar Academy – Mini CRM lớp học

Website quản lý đăng ký khóa học được xây dựng bằng PHP 8.4, Composer và JSON.

## 1. Công nghệ sử dụng

- PHP 8.4+
- Composer 2
- Monolog 3
- HTML, CSS, JavaScript
- JSON
- OOP, PSR-4 Autoload
- Repository Pattern

## 2. Chức năng

### Học viên
- Đăng ký khóa học.
- Tải ảnh học viên.
- Đăng nhập và đăng xuất.
- Xem thông tin khóa học đã đăng ký.
- Đổi mật khẩu.

### Quản trị viên
- Dashboard thống kê.
- Quản lý danh sách đăng ký.
- Tìm kiếm đăng ký.
- Xóa đăng ký.
- Quản lý tài khoản.
- Khóa và mở khóa tài khoản.

## 3. Yêu cầu môi trường

- Windows
- XAMPP (Apache)
- PHP 8.4 trở lên
- Composer 2

## 4. Cài đặt dự án

### Bước 1: Clone repository

Mở PowerShell tại thư mục `htdocs`:

```powershell
git clone https://github.com/ducbui2005hadd/dangkihoc-codestar.git codestar-portal
cd codestar-portal
```

### Bước 2: Cài đặt thư viện

```powershell
composer install
```

### Bước 3: Khởi tạo dữ liệu mẫu

```powershell
composer seed
```

Lệnh này tạo tài khoản mẫu và các file JSON cần thiết nếu chưa tồn tại. Dữ liệu hiện có sẽ được giữ nguyên.

### Bước 4: Khởi động Apache

Mở XAMPP Control Panel và nhấn Start tại Apache.

### Bước 5: Truy cập website

Mở trình duyệt:

http://localhost/codestar-portal/

## 5. Tài khoản mẫu

| Vai trò | Username | Password |
|---|---|---|
| Admin | admin | Admin@12345 |
| Student | student@example.com | Student@12345 |

Đây là tài khoản demo dành cho môi trường local.

## 6. Cấu trúc dự án

```text
codestar-portal/
├── admin/
├── assets/
│   └── styles.css
├── data/
├── database/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── run.php
├── includes/
├── logs/
├── public/
├── src/
│   ├── Exceptions/
│   ├── Logging/
│   ├── Models/
│   ├── Repositories/
│   │   └── Contracts/
│   ├── Services/
│   └── bootstrap.php
├── student/
├── uploads/
├── vendor/
├── composer.json
├── composer.lock
├── login.php
├── register.php
└── README.md
```

## 7. Dữ liệu và lưu ý

- `data/users.json`: tài khoản người dùng.
- `data/registrations.json`: thông tin đăng ký khóa học.
- `uploads/`: ảnh học viên tải lên.
- `logs/`: nhật ký hoạt động và lỗi ứng dụng.
- `vendor/`: thư viện Composer.

Các thư mục và file dữ liệu cá nhân không được đưa lên repository công khai.

Nếu chạy trên máy mới, hãy sử dụng `composer seed` để khởi tạo dữ liệu.

## 8.PHP Native vs Laravel Comparison

The Codestar Academy Portal was implemented in two versions: PHP Native and Laravel.

### Lines of Code (LOC)

| Metric | PHP Native | Laravel |
|---|---:|---:|
| PHP / Source Files | 26 | 50 |
| Lines of Code | 1,440 | 3,221 |

**Scope of measurement:**
- PHP Native: all PHP files excluding Laravel and vendor directories.
- Laravel: application code, routes, Blade views, migrations, factories, and seeders.
- Third-party vendor packages and generated cache files are excluded.

The Laravel implementation contains more lines of code because it follows a structured MVC architecture and separates responsibilities into controllers, models, form requests, migrations, factories, seeders, and Blade templates.

### 5 Things Laravel Provides

1. **Routing:** Resource Controllers and named routes simplify CRUD routing.
2. **Validation:** Form Requests centralize validation rules and error messages.
3. **Database ORM:** Eloquent provides models and relationships instead of manually handling database queries.
4. **Database Management:** Migrations, factories, and seeders make database structure and sample data reproducible.
5. **View Architecture:** Blade layouts and templates support reusable UI components and cleaner presentation logic.

### Conclusion

PHP Native offers direct control and a relatively small implementation for this project. Laravel introduces more structure and conventions, making the application easier to organize, extend, and maintain as its features grow.

## 9. Repository

https://github.com/ducbui2005hadd/dangkihoc-codestar