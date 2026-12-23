<?php
require_once __DIR__ . '/../dao/StudentDAOPDO.php';
require_once __DIR__ . '/../functions/student_validation.php';

$action = (string) ($_GET['action'] ?? '');
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT) ?: null;
$keyword = trim((string) ($_GET['keyword'] ?? ''));
$errors = [];
$errorMessage = null;
$redirectUrl = null;
$students = [];
$studentToEdit = null;
$formData = [
    'studentCode' => '',
    'fullName' => '',
    'phone' => '',
    'gender' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['operation'] ?? $_GET['action'] ?? '');
    $id = filter_var($_POST['id'] ?? $_GET['id'] ?? null, FILTER_VALIDATE_INT) ?: null;
}

$studentDAO = null;
try {
    $studentDAO = new StudentDAOPDO();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
        if (!$id || !$studentDAO->delete($id)) {
            $errors[] = 'Sinh viên không tồn tại hoặc không thể xóa.';
        } else {
            $redirectUrl = 'test-pdo4.php?message=deleted';
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['add', 'edit'], true)) {
        $validation = validateStudentInput($_POST);
        $formData = $validation['data'];
        $errors = $validation['errors'];

        if ($action === 'edit' && !$id) {
            $errors[] = 'Mã bản ghi cần cập nhật không hợp lệ.';
        }

        if (!$errors) {
            $student = new Student(
                $formData['studentCode'],
                $formData['fullName'],
                $formData['phone'] !== '' ? $formData['phone'] : null,
                $formData['gender']
            );

            if ($action === 'edit') {
                $student->id = $id;
                $studentDAO->update($student);
                $redirectUrl = 'test-pdo4.php?message=updated';
            } else {
                $studentDAO->insert($student);
                $redirectUrl = 'test-pdo4.php?message=added';
            }
        }
    }

    if ($action === 'edit' && $id) {
        $studentToEdit = $studentDAO->getById($id);
        if ($studentToEdit && !$formData['studentCode']) {
            $formData = [
                'studentCode' => $studentToEdit->studentCode,
                'fullName' => $studentToEdit->fullName,
                'phone' => $studentToEdit->phone ?? '',
                'gender' => $studentToEdit->gender,
            ];
        }
    }

    $students = $studentDAO->search($keyword);
} catch (PDOException $exception) {
    $errorMessage = $exception->getCode() === '23000'
        ? 'Mã sinh viên này đã tồn tại.'
        : $exception->getMessage();
} finally {
    if ($studentDAO) {
        $studentDAO->close();
    }
}

if ($redirectUrl !== null) {
    header('Location: ' . $redirectUrl);
    exit;
}

$messages = [
    'added' => 'Đã thêm sinh viên.',
    'updated' => 'Đã cập nhật sinh viên.',
    'deleted' => 'Đã xóa sinh viên.',
];
$message = $messages[(string) ($_GET['message'] ?? '')] ?? null;
$showForm = in_array($action, ['add', 'edit'], true);
$studentCode = $formData['studentCode'];
$fullName = $formData['fullName'];
$phone = $formData['phone'];
$gender = $formData['gender'];
$formAction = $action === 'edit'
    ? 'test-pdo4.php?action=edit&id=' . (int) $id
    : 'test-pdo4.php?action=add';
$buttonText = $action === 'edit' ? 'Cập nhật' : 'Thêm sinh viên';
$pageTitle = 'PDO CRUD sinh viên | Lab 5';
require __DIR__ . '/../includes/header.php';
?>
<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h2 mb-1">Quản lý sinh viên bằng PDO</h1>
            <p class="text-secondary mb-0">Tìm kiếm, thêm, sửa và xóa bản ghi.</p>
        </div>
        <?php if (!$showForm): ?>
            <a class="btn btn-primary" href="test-pdo4.php?action=add">Thêm sinh viên</a>
        <?php endif; ?>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if ($errorMessage): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($showForm): ?>
        <section class="content-card bg-white p-3 p-md-4 mb-4">
            <h2 class="h4"><?= $action === 'edit' ? 'Sửa sinh viên' : 'Thêm sinh viên' ?></h2>
            <?php if ($action === 'edit' && !$studentToEdit): ?>
                <div class="alert alert-warning">Không tìm thấy sinh viên này.</div>
            <?php else: ?>
                <?php require __DIR__ . '/../includes/student_form.php'; ?>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <form class="row g-2 mb-3" action="test-pdo4.php" method="get">
        <div class="col-sm-8 col-md-6">
            <label class="form-label" for="keyword">Tìm theo họ và tên</label>
            <input class="form-control" type="search" id="keyword" name="keyword"
                   value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-sm-auto align-self-end">
            <button class="btn btn-outline-primary" type="submit">Tìm</button>
            <a class="btn btn-outline-secondary" href="test-pdo4.php">Xóa lọc</a>
        </div>
    </form>

    <?php if (!$errorMessage): ?>
        <div class="table-responsive content-card bg-white p-3">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr><th>ID</th><th>Mã SV</th><th>Họ tên</th><th>Điện thoại</th><th>Giới tính</th><th>Thao tác</th></tr>
                </thead>
                <tbody>
                    <?php if (!$students): ?>
                        <tr><td colspan="6" class="text-center">Không có sinh viên phù hợp.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= (int) $student->id ?></td>
                            <td><?= htmlspecialchars($student->studentCode, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($student->fullName, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($student->phone ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($student->gender, ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-nowrap">
                                <a class="btn btn-warning btn-sm"
                                   href="test-pdo4.php?action=edit&id=<?= (int) $student->id ?>">Sửa</a>
                                <form class="d-inline" action="test-pdo4.php" method="post"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa sinh viên này?');">
                                    <input type="hidden" name="operation" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $student->id ?>">
                                    <button class="btn btn-danger btn-sm" type="submit">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
