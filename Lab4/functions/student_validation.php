<?php
declare(strict_types=1);

/** @return array{data: array<string, string>, errors: string[]} */
function validateStudentInput(array $input): array
{
    $data = [
        'studentCode' => trim((string) ($input['studentCode'] ?? '')),
        'fullName' => trim((string) ($input['fullName'] ?? '')),
        'phone' => trim((string) ($input['phone'] ?? '')),
        'gender' => trim((string) ($input['gender'] ?? '')),
    ];
    $errors = [];

    if ($data['studentCode'] === '') {
        $errors[] = 'Mã sinh viên không được để trống.';
    } elseif (mb_strlen($data['studentCode'], 'UTF-8') > 20) {
        $errors[] = 'Mã sinh viên không được dài quá 20 ký tự.';
    }

    if ($data['fullName'] === '') {
        $errors[] = 'Họ và tên không được để trống.';
    } elseif (mb_strlen($data['fullName'], 'UTF-8') > 100) {
        $errors[] = 'Họ và tên không được dài quá 100 ký tự.';
    }

    if (mb_strlen($data['phone'], 'UTF-8') > 20) {
        $errors[] = 'Số điện thoại không được dài quá 20 ký tự.';
    }

    if (!in_array($data['gender'], ['Nam', 'Nữ'], true)) {
        $errors[] = 'Vui lòng chọn giới tính hợp lệ.';
    }

    return ['data' => $data, 'errors' => $errors];
}
