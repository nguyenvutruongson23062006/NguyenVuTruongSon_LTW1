<?php
$pageTitle = 'PDO MySQL | Lab 5';
require_once __DIR__ . '/../config/DatabasePDO.php';

$students = [];
$errorMessage = null;
$statement = null;
$connection = null;

try {
    $connection = DatabasePDO::getConnection();
    $statement = $connection->query(
        'SELECT id, studentcode, fullname, phone, gender, created_at
         FROM students ORDER BY id DESC'
    );
    $students = $statement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    $errorMessage = $exception->getMessage();
} finally {
    $statement = null;
    $connection = null;
}

require __DIR__ . '/../includes/header.php';
?>
<main class="container py-4">
    <h1 class="h2">PDO kết nối MySQL</h1>
    <p>Đọc danh sách sinh viên từ database của Lab 4.</p>

    <?php if ($errorMessage): ?>
        <div class="alert alert-danger">
            Kết nối hoặc truy vấn thất bại:
            <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php else: ?>
        <div class="alert alert-success">
            Kết nối MySQL thành công. Tìm thấy <?= count($students) ?> sinh viên.
        </div>
        <section class="content-card bg-white p-3">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                        <tr><th>ID</th><th>Mã SV</th><th>Họ tên</th><th>Điện thoại</th><th>Giới tính</th><th>Ngày tạo</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?= (int) $student['id'] ?></td>
                                <td><?= htmlspecialchars($student['studentcode'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student['fullname'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($student['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student['gender'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
