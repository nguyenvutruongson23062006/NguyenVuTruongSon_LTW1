<?php
require_once __DIR__ . '/dao/StudentDAO.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: student_index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: student_index.php');
    exit;
}

try {
    $studentDAO = new StudentDAO();
    $student = $studentDAO->getById($id);
    if (!$student || !$studentDAO->delete($id)) {
        header('Location: student_index.php?message=delete_error');
        exit;
    }
    $studentDAO->close();

    header('Location: student_index.php?message=deleted');
    exit;
} catch (mysqli_sql_exception $exception) {
    header('Location: student_index.php?message=delete_error');
    exit;
}
