<?php
$pageTitle = 'PDO SQLite | Lab 5';
$drivers = PDO::getAvailableDrivers();
$students = [];
$errorMessage = null;
$connection = null;

try {
    if (!in_array('sqlite', $drivers, true)) {
        throw new PDOException('PDO SQLite driver đang tắt trong php.ini.');
    }

    $databaseFile = __DIR__ . '/data/student_db.sqlite';
    $connection = new PDO('sqlite:' . $databaseFile);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $connection->exec(
        'CREATE TABLE IF NOT EXISTS students (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            studentcode TEXT NOT NULL UNIQUE,
            fullname TEXT NOT NULL,
            phone TEXT,
            gender TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )'
    );

    $insert = $connection->prepare(
        'INSERT OR IGNORE INTO students (studentcode, fullname, phone, gender)
         VALUES (:studentCode, :fullName, :phone, :gender)'
    );
    $sampleStudents = [
        ['SV001', 'Nguyễn Văn An', '0901234561', 'Nam'],
        ['SV002', 'Trần Thị Bình', '0901234562', 'Nữ'],
        ['SV003', 'Lê Văn Minh', '0901234563', 'Nam'],
        ['SV004', 'Phạm Thị Lan', '0901234564', 'Nữ'],
        ['SV005', 'Hoàng Văn Nam', '0901234565', 'Nam'],
    ];

    foreach ($sampleStudents as [$studentCode, $fullName, $phone, $gender]) {
        $insert->execute([
            'studentCode' => $studentCode,
            'fullName' => $fullName,
            'phone' => $phone,
            'gender' => $gender,
        ]);
    }

    $students = $connection
        ->query('SELECT * FROM students ORDER BY id')
        ->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    $errorMessage = $exception->getMessage();
} finally {
    $insert = null;
    $connection = null;
}

require __DIR__ . '/../includes/header.php';
?>
<main class="container py-4">
    <h1 class="h2">PDO kết nối SQLite</h1>
    <p>Các PDO driver đang có: <code><?= htmlspecialchars(implode(', ', $drivers), ENT_QUOTES, 'UTF-8') ?></code></p>

    <?php if ($errorMessage): ?>
        <div class="alert alert-danger">
            Không tạo hoặc đọc được database SQLite:
            <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php else: ?>
        <div class="alert alert-success">
            Kết nối SQLite thành công. Database lưu tại
            <code>testPDO/data/student_db.sqlite</code>.
        </div>
        <div class="table-responsive content-card bg-white p-3">
            <table class="table table-striped mb-0">
                <thead class="table-dark"><tr><th>ID</th><th>Mã SV</th><th>Họ tên</th><th>Điện thoại</th><th>Giới tính</th></tr></thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= (int) $student['id'] ?></td>
                            <td><?= htmlspecialchars($student['studentcode'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($student['fullname'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($student['phone'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($student['gender'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
