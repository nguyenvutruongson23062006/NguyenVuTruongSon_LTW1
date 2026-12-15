<?php
require_once __DIR__ . '/dao/StudentDAO.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: student_index.php');
    exit;
}

$student = null;
$databaseError = false;
try {
    $studentDAO = new StudentDAO();
    $student = $studentDAO->getById($id);
    $studentDAO->close();
} catch (mysqli_sql_exception $exception) {
    $databaseError = true;
}

$pageTitle = 'Chi tiết sinh viên | Lab 4';
require __DIR__ . '/includes/header.php';
?>
<main class="container py-4">
    <h1 class="h2 mb-3">Chi tiết sinh viên</h1>

    <?php if ($databaseError): ?>
        <div class="alert alert-danger">Không kết nối được cơ sở dữ liệu.</div>
    <?php elseif (!$student): ?>
        <div class="alert alert-warning">Không tìm thấy sinh viên này.</div>
    <?php else: ?>
        <section class="content-card bg-white p-3 p-md-4">
            <table class="table table-bordered mb-0">
                <tbody>
                    <tr><th>Mã sinh viên</th><td><?= htmlspecialchars($student->studentCode, ENT_QUOTES, 'UTF-8') ?></td></tr>
                    <tr><th>Họ và tên</th><td><?= htmlspecialchars($student->fullName, ENT_QUOTES, 'UTF-8') ?></td></tr>
                    <tr><th>Số điện thoại</th><td><?= htmlspecialchars($student->phone ?? '—', ENT_QUOTES, 'UTF-8') ?></td></tr>
                    <tr><th>Giới tính</th><td><?= htmlspecialchars($student->gender, ENT_QUOTES, 'UTF-8') ?></td></tr>
                    <tr><th>Ngày tạo</th><td><?= htmlspecialchars($student->createdAt ?? '', ENT_QUOTES, 'UTF-8') ?></td></tr>
                </tbody>
            </table>
            <a class="btn btn-secondary mt-3" href="student_index.php">Quay lại</a>
            <a class="btn btn-warning mt-3" href="student_edit.php?id=<?= $student->id ?>">Sửa thông tin</a>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
