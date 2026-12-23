<?php
require_once __DIR__ . '/dao/StudentDAOPDO.php';
require_once __DIR__ . '/functions/student_validation.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: student_index.php');
    exit;
}

$studentDAO = null;
$student = null;
$databaseError = false;
try {
    $studentDAO = new StudentDAOPDO();
    $student = $studentDAO->getById($id);
} catch (PDOException $exception) {
    $databaseError = true;
}

$errors = [];
$formData = [
    'studentCode' => $student?->studentCode ?? '',
    'fullName' => $student?->fullName ?? '',
    'phone' => $student?->phone ?? '',
    'gender' => $student?->gender ?? '',
];

if (!$databaseError && $student && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation = validateStudentInput($_POST);
    $formData = $validation['data'];
    $errors = $validation['errors'];

    if (!$errors) {
        try {
            $updatedStudent = new Student(
                $formData['studentCode'],
                $formData['fullName'],
                $formData['phone'] !== '' ? $formData['phone'] : null,
                $formData['gender']
            );
            $updatedStudent->id = $id;
            $studentDAO->update($updatedStudent);
            $studentDAO->close();

            header('Location: student_index.php?message=updated');
            exit;
        } catch (PDOException $exception) {
            $errors[] = $exception->getCode() === '23000'
                ? 'Mã sinh viên này đã được sử dụng.'
                : 'Không thể cập nhật sinh viên. Hãy thử lại.';
        }
    }
}

if ($studentDAO) {
    $studentDAO->close();
}

$pageTitle = 'Sửa sinh viên | Lab 4';
$studentCode = $formData['studentCode'];
$fullName = $formData['fullName'];
$phone = $formData['phone'];
$gender = $formData['gender'];
$formAction = 'student_edit.php?id=' . $id;
$buttonText = 'Cập nhật';
require __DIR__ . '/includes/header.php';
?>
<main class="container py-4">
    <h1 class="h2 mb-3">Cập nhật sinh viên</h1>

    <?php if ($databaseError): ?>
        <div class="alert alert-danger">Không kết nối được cơ sở dữ liệu.</div>
    <?php elseif (!$student): ?>
        <div class="alert alert-warning">Không tìm thấy sinh viên này.</div>
    <?php else: ?>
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
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
