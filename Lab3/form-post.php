<?php
$pageTitle = 'Form POST | LTW1 Lab 3';
$genders = ['1' => 'Nam', '2' => 'Nữ', '3' => 'Khác'];
$classes = ['LTW1-A', 'LTW1-B', 'LTW1-C', 'LTW1-D'];
$errors = [];
$fullname = $age = $email = $gender = $mclass = '';
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($submitted) {
    $fullname = trim((string) ($_POST['fullname'] ?? ''));
    $age = trim((string) ($_POST['age'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $gender = (string) ($_POST['gender'] ?? '');
    $mclass = (string) ($_POST['mclass'] ?? '');

    if ($fullname === '') {
        $errors[] = 'Họ và tên không được để trống.';
    } elseif (mb_strlen($fullname, 'UTF-8') < 5) {
        $errors[] = 'Họ và tên phải có ít nhất 5 ký tự.';
    }

    $isValidAge = filter_var($age, FILTER_VALIDATE_INT) !== false;
    if (!$isValidAge || (int) $age < 18 || (int) $age > 60) {
        $errors[] = 'Tuổi phải là số nguyên từ 18 đến 60.';
    }

    if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Email không đúng định dạng.';
    }

    if (!array_key_exists($gender, $genders)) {
        $errors[] = 'Vui lòng chọn giới tính hợp lệ.';
    }

    if (!in_array($mclass, $classes, true)) {
        $errors[] = 'Vui lòng chọn lớp hợp lệ.';
    }
}

require __DIR__ . '/includes/header.php';
?>
<main class="container py-5">
    <div class="form-panel mx-auto">
        <p class="section-kicker mb-1">Truyền dữ liệu trong Request Body</p>
        <h1 class="h2 fw-bold mb-4">Thông tin sinh viên · POST</h1>

        <section class="content-card bg-white p-4 p-md-5">
            <form action="form-post.php" method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label" for="fullname">Họ và tên</label>
                    <input class="form-control" id="fullname" name="fullname"
                           type="text" minlength="5"
                           value="<?= htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8') ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="age">Tuổi</label>
                    <input class="form-control" id="age" name="age"
                           type="number" min="18" max="60"
                           value="<?= htmlspecialchars($age, ENT_QUOTES, 'UTF-8') ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" id="email" name="email"
                           type="email"
                           value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                           required>
                </div>

                <fieldset class="mb-3">
                    <legend class="form-label fs-6">Giới tính</legend>
                    <?php foreach ($genders as $value => $label): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio"
                                   name="gender" id="gender<?= $value ?>"
                                   value="<?= $value ?>"
                                   <?= $gender === $value ? 'checked' : '' ?>>
                            <label class="form-check-label" for="gender<?= $value ?>">
                                <?= $label ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </fieldset>

                <div class="mb-4">
                    <label class="form-label" for="mclass">Lớp</label>
                    <select class="form-select" name="mclass" id="mclass">
                        <option value="">-- Chọn lớp --</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= $class ?>"
                                <?= $mclass === $class ? 'selected' : '' ?>>
                                <?= $class ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Gửi thông tin</button>
                    <button class="btn btn-outline-secondary" type="reset">Làm lại</button>
                </div>
            </form>
        </section>

        <?php if ($submitted && $errors): ?>
            <div class="alert alert-danger mt-4">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php elseif ($submitted): ?>
            <section class="card result-card mt-4">
                <div class="card-header bg-success text-white fw-semibold">
                    Thông tin hợp lệ
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th>Họ và tên</th>
                                <td><?= htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <th>Tuổi</th>
                                <td><?= htmlspecialchars($age, ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <th>Giới tính</th>
                                <td><?= htmlspecialchars($genders[$gender], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <th>Lớp</th>
                                <td><?= htmlspecialchars($mclass, ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
