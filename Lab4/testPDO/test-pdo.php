<?php
$pageTitle = 'Thực hành PDO | Lab 5';
require __DIR__ . '/../includes/header.php';
?>
<main class="container py-4">
    <h1 class="h2">Thực hành PDO · Lab 5</h1>
    <p>Chọn bài kiểm tra kết nối hoặc thao tác dữ liệu bằng PDO.</p>
    <div class="list-group">
        <a class="list-group-item list-group-item-action" href="test-pdo1.php">
            1. Kết nối và truy vấn MySQL
        </a>
        <a class="list-group-item list-group-item-action" href="test-pdo2.php">
            2. Kiểm tra PDO drivers và dùng SQLite
        </a>
        <a class="list-group-item list-group-item-action" href="test-pdo3.php">
            3. Tìm kiếm sinh viên bằng Prepared Statement
        </a>
        <a class="list-group-item list-group-item-action" href="test-pdo4.php">
            4. Thêm, sửa, xóa và tìm kiếm sinh viên
        </a>
        <a class="list-group-item list-group-item-action" href="test-pdo5.php">
            5. Thử kết nối SQL Server
        </a>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
