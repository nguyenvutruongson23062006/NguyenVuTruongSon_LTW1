<?php
$studentCode = $studentCode ?? '';
$fullName = $fullName ?? '';
$phone = $phone ?? '';
$gender = $gender ?? '';
$formAction = $formAction ?? '';
$buttonText = $buttonText ?? 'Lưu';
?>
<form action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>" method="post">
    <div class="mb-3">
        <label class="form-label" for="studentCode">
            Mã sinh viên <span class="required-mark">*</span>
        </label>
        <input class="form-control" type="text" id="studentCode"
               name="studentCode" maxlength="20" required
               value="<?= htmlspecialchars($studentCode, ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label" for="fullName">
            Họ và tên <span class="required-mark">*</span>
        </label>
        <input class="form-control" type="text" id="fullName"
               name="fullName" maxlength="100" required
               value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label" for="phone">Số điện thoại</label>
        <input class="form-control" type="tel" id="phone"
               name="phone" maxlength="20"
               value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <fieldset class="mb-4">
        <legend class="form-label fs-6">
            Giới tính <span class="required-mark">*</span>
        </legend>
        <?php foreach (['Nam', 'Nữ'] as $option): ?>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender"
                       id="gender<?= $option === 'Nam' ? 'Male' : 'Female' ?>"
                       value="<?= $option ?>" required
                       <?= $gender === $option ? 'checked' : '' ?>>
                <label class="form-check-label"
                       for="gender<?= $option === 'Nam' ? 'Male' : 'Female' ?>">
                    <?= $option ?>
                </label>
            </div>
        <?php endforeach; ?>
    </fieldset>

    <button class="btn btn-primary" type="submit">
        <?= htmlspecialchars($buttonText, ENT_QUOTES, 'UTF-8') ?>
    </button>
    <a class="btn btn-outline-secondary" href="student_index.php">Quay lại</a>
</form>
