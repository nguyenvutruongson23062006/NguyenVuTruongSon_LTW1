<?php
$pageTitle = $pageTitle ?? 'CodeLab | Thực hành PHP';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Website thực hành lập trình PHP và phát triển web.">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <span class="brand-mark" aria-hidden="true">&lt;/&gt;</span>
                <span>LTW1 · Lab 3</span>
            </a>
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false"
                    aria-label="Mở menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <?php
                    $navItems = [
                        'index.php' => 'Trang chủ',
                        'about.php' => 'Giới thiệu',
                        'index2.php' => 'Sinh viên',
                        'form-get.php' => 'Form GET',
                        'form-post.php' => 'Form POST',
                    ];
                    foreach ($navItems as $file => $label):
                    ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $currentPage === $file ? ' active' : '' ?>"
                           href="<?= htmlspecialchars($file, ENT_QUOTES, 'UTF-8') ?>"
                           <?= $currentPage === $file ? 'aria-current="page"' : '' ?>>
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
