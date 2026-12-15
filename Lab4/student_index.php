<?php
$pageTitle = 'Danh sách sinh viên | Lab 4';
require_once __DIR__ . '/dao/StudentDAO.php';

$students = [];
$databaseError = false;
try {
    $studentDAO = new StudentDAO();
    $students = $studentDAO->getAll();
    $studentDAO->close();
} catch (mysqli_sql_exception $exception) {
    $databaseError = true;
}

$messages = [
    'added' => 'Đã thêm sinh viên.',
    'updated' => 'Đã cập nhật thông tin sinh viên.',
    'deleted' => 'Đã xóa sinh viên.',
    'delete_error' => 'Không thể xóa sinh viên. Có thể sinh viên không còn tồn tại.',
];
$message = $messages[(string) ($_GET['message'] ?? '')] ?? null;
require __DIR__ . '/includes/header.php';
?>
<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <h1 class="h2 mb-1">Danh sách sinh viên</h1>
            <p class="text-secondary mb-0">Dữ liệu được đọc từ bảng students.</p>
        </div>
        <a class="btn btn-primary" href="student_add.php">Thêm sinh viên</a>
    </div>

    <?php if ($databaseError): ?>
        <div class="alert alert-danger">
            Không kết nối được cơ sở dữ liệu. Hãy bật MySQL trong XAMPP và nhập
            file <code>database/nguyenvutruongson_mydb1.sql</code> bằng phpMyAdmin.
        </div>
    <?php elseif ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (!$databaseError): ?>
        <section class="content-card bg-white p-3">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>STT</th>
                            <th>Mã sinh viên</th>
                            <th>Họ và tên</th>
                            <th>Điện thoại</th>
                            <th>Giới tính</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$students): ?>
                            <tr><td colspan="7" class="text-center">Chưa có sinh viên.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($students as $index => $student): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($student->studentCode, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student->fullName, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student->phone ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student->gender, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student->createdAt ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-nowrap">
                                    <a class="btn btn-info btn-sm text-white"
                                       href="student_detail.php?id=<?= $student->id ?>">Chi tiết</a>
                                    <a class="btn btn-warning btn-sm"
                                       href="student_edit.php?id=<?= $student->id ?>">Sửa</a>
                                    <form class="d-inline" action="student_delete.php" method="post"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa sinh viên này?');">
                                        <input type="hidden" name="id" value="<?= $student->id ?>">
                                        <button class="btn btn-danger btn-sm" type="submit">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
