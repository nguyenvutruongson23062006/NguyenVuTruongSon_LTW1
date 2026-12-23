<?php
require_once __DIR__ . '/../dao/StudentDAOPDO.php';

$keyword = trim((string) ($_GET['keyword'] ?? ''));
$students = [];
$errorMessage = null;
$studentDAO = null;

try {
    $studentDAO = new StudentDAOPDO();
    $students = $studentDAO->search($keyword);
} catch (PDOException $exception) {
    $errorMessage = $exception->getMessage();
} finally {
    if ($studentDAO) {
        $studentDAO->close();
    }
}

$pageTitle = 'Tìm sinh viên | Lab 5';
require __DIR__ . '/../includes/header.php';
?>
<main class="container py-4">
    <h1 class="h2">Tìm sinh viên bằng PDO</h1>
    <form class="row g-2 mb-3" action="test-pdo3.php" method="get">
        <div class="col-sm-8 col-md-6">
            <label class="form-label" for="keyword">Tìm theo họ và tên</label>
            <input class="form-control" type="search" id="keyword" name="keyword"
                   value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
                   placeholder="Nhập tên hoặc một phần tên">
        </div>
        <div class="col-sm-auto align-self-end">
            <button class="btn btn-primary" type="submit">Tìm kiếm</button>
            <a class="btn btn-outline-secondary" href="test-pdo3.php">Xóa lọc</a>
        </div>
    </form>

    <?php if ($errorMessage): ?>
        <div class="alert alert-danger">
            Truy vấn thất bại: <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php else: ?>
        <p>Tìm thấy <?= count($students) ?> sinh viên.</p>
        <div class="table-responsive content-card bg-white p-3">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark"><tr><th>ID</th><th>Mã SV</th><th>Họ tên</th><th>Điện thoại</th><th>Giới tính</th></tr></thead>
                <tbody>
                    <?php if (!$students): ?>
                        <tr><td colspan="5" class="text-center">Không tìm thấy sinh viên.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= (int) $student->id ?></td>
                            <td><?= htmlspecialchars($student->studentCode, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($student->fullName, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($student->phone ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($student->gender, ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
