<?php
$pageTitle = 'PDO SQL Server | Lab 5';
$server = 'localhost,1433';
$database = 'master';
$availableDrivers = PDO::getAvailableDrivers();
$connectionMessage = null;
$connectionError = null;
$connection = null;

try {
    if (!in_array('sqlsrv', $availableDrivers, true)) {
        throw new PDOException(
            'PHP chưa có PDO_SQLSRV. Cần cài driver Microsoft phù hợp với phiên bản PHP.'
        );
    }

    $dsn = 'sqlsrv:Server=' . $server
        . ';Database=' . $database
        . ';TrustServerCertificate=1';
    // Bỏ username/password để PDO_SQLSRV dùng Windows Authentication.
    $connection = new PDO($dsn, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $connectionMessage = 'Kết nối SQL Server thành công.';
} catch (PDOException $exception) {
    $connectionError = $exception->getMessage();
} finally {
    $connection = null;
}

require __DIR__ . '/../includes/header.php';
?>
<main class="container py-4">
    <h1 class="h2">PDO kết nối SQL Server</h1>
    <p>Các PDO driver đang có:
        <code><?= htmlspecialchars(implode(', ', $availableDrivers), ENT_QUOTES, 'UTF-8') ?></code>
    </p>

    <?php if ($connectionMessage): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($connectionMessage, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            Chưa kết nối được: <?= htmlspecialchars($connectionError ?? '', ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <p class="mb-1">DSN mẫu:</p>
    <pre><code>sqlsrv:Server=localhost,1433;Database=master;TrustServerCertificate=1</code></pre>
    <p class="text-secondary">
        Trang dùng Windows Authentication để thử kết nối. Nếu tài khoản Windows chạy Apache
        chưa được cấp quyền trên SQL Server, hãy thêm quyền cho tài khoản đó trong SSMS.
    </p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
