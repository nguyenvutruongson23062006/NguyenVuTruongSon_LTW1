<?php
$pageTitle = 'Form GET | LTW1 Lab 3';
require __DIR__ . '/includes/header.php';

$genders = ['1' => 'Nam', '2' => 'Nữ', '3' => 'Khác'];
$classes = ['LTW1-A', 'LTW1-B', 'LTW1-C', 'LTW1-D'];
$submitted = $_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['fullname']);

$fullname = trim((string) ($_GET['fullname'] ?? ''));
$age = (string) ($_GET['age'] ?? '');
$email = trim((string) ($_GET['email'] ?? ''));
$gender = (string) ($_GET['gender'] ?? '');
$mclass = (string) ($_GET['mclass'] ?? '');
?>
<main class="container py-5">
    <div class="form-panel mx-auto">
        <p class="section-kicker mb-1">Truyền dữ liệu qua Query String</p>
        <h1 class="h2 fw-bold mb-4">Thông tin sinh viên · GET</h1>

        <section class="content-card bg-white p-4 p-md-5">
            <form action="form-get.php" method="get">
                <div class="mb-3">
                    <label class="form-label" for="fullname">Họ và tên</label>
                    <input class="form-control" id="fullname" name="fullname"
                           type="text"
                           value="<?= htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8') ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="age">Tuổi</label>
                    <input class="form-control" id="age" name="age"
                           type="number" min="1" max="100"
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
                                   value="<?= $value ?>" required
                                   <?= $gender === $value ? 'checked' : '' ?>>
                            <label class="form-check-label" for="gender<?= $value ?>">
                                <?= $label ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </fieldset>

                <div class="mb-4">
                    <label class="form-label" for="mclass">Lớp</label>
                    <select class="form-select" name="mclass" id="mclass" required>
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

        <?php if ($submitted): ?>
            <section class="card result-card mt-4">
                <div class="card-header bg-primary text-white fw-semibold">
                    Thông tin đã nhập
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
                                <td><?= htmlspecialchars($genders[$gender] ?? 'Không hợp lệ', ENT_QUOTES, 'UTF-8') ?></td>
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
