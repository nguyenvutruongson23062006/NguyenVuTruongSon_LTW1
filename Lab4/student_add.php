<?php
require_once __DIR__ . '/dao/StudentDAOPDO.php';
require_once __DIR__ . '/functions/student_validation.php';

$errors = [];
$formData = [
    'studentCode' => '',
    'fullName' => '',
    'phone' => '',
    'gender' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation = validateStudentInput($_POST);
    $formData = $validation['data'];
    $errors = $validation['errors'];

    if (!$errors) {
        try {
            $student = new Student(
                $formData['studentCode'],
                $formData['fullName'],
                $formData['phone'] !== '' ? $formData['phone'] : null,
                $formData['gender']
            );
            $studentDAO = new StudentDAOPDO();
            $studentDAO->insert($student);
            $studentDAO->close();

            header('Location: student_index.php?message=added');
            exit;
        } catch (PDOException $exception) {
            $errors[] = $exception->getCode() === '23000'
                ? 'Mã sinh viên này đã tồn tại.'
                : 'Không thể lưu sinh viên. Hãy kiểm tra kết nối cơ sở dữ liệu.';
        }
    }
}

$pageTitle = 'Thêm sinh viên | Lab 4';
$studentCode = $formData['studentCode'];
$fullName = $formData['fullName'];
$phone = $formData['phone'];
$gender = $formData['gender'];
$formAction = 'student_add.php';
$buttonText = 'Lưu sinh viên';
require __DIR__ . '/includes/header.php';
?>
<main class="container py-4">
    <h1 class="h2 mb-3">Thêm sinh viên</h1>
    <section class="content-card bg-white p-3 p-md-4">
        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php require __DIR__ . '/includes/student_form.php'; ?>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
