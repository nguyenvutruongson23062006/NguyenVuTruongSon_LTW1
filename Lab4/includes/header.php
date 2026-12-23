<?php
$pageTitle = $pageTitle ?? 'Lab 4 | Lập trình Web 1';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$insideTestPDO = str_contains($scriptPath, '/testPDO/');
$basePath = $insideTestPDO ? '../' : '';
$pdoPage = $insideTestPDO ? 'test-pdo.php' : 'testPDO/test-pdo.php';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $basePath ?>assets/style.css" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= $basePath ?>index.php">LTW1 · Lab 4</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav"
                    aria-expanded="false" aria-label="Mở menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <?php
                    $navItems = [
                        $basePath . 'index.php' => 'Trang chủ',
                        $basePath . 'student_index.php' => 'Sinh viên',
                        $basePath . $pdoPage => 'Thực hành PDO',
                    ];
                    foreach ($navItems as $file => $label):
                    ?>
                        <li class="nav-item">
                            <a class="nav-link<?= $currentPage === $file ? ' active' : '' ?>"
                               href="<?= htmlspecialchars($file, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
<div class="page-shell">
