<?php
$pageTitle = 'Trang chủ | Lab 4';
require __DIR__ . '/includes/header.php';
?>
<main class="container py-5">
    <section class="content-card bg-white p-4 p-lg-5">
        <h1 class="h2 fw-bold">Lab 4 · Kết nối cơ sở dữ liệu</h1>
        <p class="lead">Quản lý danh sách sinh viên bằng PHP, MySQLi và MySQL.</p>
        <p>
            Bài thực hành này sử dụng Prepared Statement để thêm, xem, sửa và xóa
            thông tin sinh viên trong cơ sở dữ liệu.
        </p>
        <a class="btn btn-primary" href="student_index.php">Mở danh sách sinh viên</a>
        <a class="btn btn-outline-secondary" href="database/nguyenvutruongson_mydb1.sql" download>
            Tải file SQL
        </a>
        <a class="btn btn-outline-secondary" href="testPDO/test-pdo.php">Bài thực hành PDO</a>
        <div class="alert alert-info mt-4 mb-0">
            Trước khi mở danh sách, hãy tạo database bằng file SQL trong thư mục
            <code>database</code> nếu bạn chưa có database.
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
