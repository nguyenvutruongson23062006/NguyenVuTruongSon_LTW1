<?php
$pageTitle = 'Danh sách sinh viên | CodeLab';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/classes/Student.php';
$students = [
    new Student('SV001', 'Nguyễn Minh Anh', 'Nữ', 2005, 9.5, 9.0, 9.5),
    new Student('SV002', 'Trần Quốc Bảo', 'Nam', 2004, 8.0, 8.5, 7.5),
    new Student('SV003', 'Lê Hoàng Chi', 'Nữ', 2005, 7.0, 7.5, 6.5),
    new Student('SV004', 'Phạm Đức Dũng', 'Nam', 2003, 6.0, 5.5, 6.0),
    new Student('SV005', 'Võ Thảo Giang', 'Nữ', 2004, 8.5, 9.0, 8.0),
    new Student('SV006', 'Đặng Anh Huy', 'Nam', 2005, 4.5, 5.0, 4.0),
    new Student('SV007', 'Bùi Ngọc Lan', 'Nữ', 2003, 9.0, 9.5, 9.0),
    new Student('SV008', 'Đỗ Thành Nam', 'Nam', 2004, 6.5, 6.0, 7.0),
    new Student('SV009', 'Hoàng Yến Nhi', 'Nữ', 2005, 7.5, 8.0, 7.0),
    new Student('SV010', 'Nguyễn Gia Phúc', 'Nam', 2003, 8.0, 7.5, 8.5),
];
?>
<main class="container py-5">
    <div class="mb-4">
        <p class="section-kicker mb-1">Class &amp; Object</p>
        <h1 class="h2 fw-bold">Danh sách sinh viên</h1>
        <p class="text-secondary mb-0">
            10 đối tượng Student với điểm số, xếp loại và điều kiện học bổng.
        </p>
    </div>

    <section class="content-card bg-white p-3 p-lg-4">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Mã SV</th>
                        <th>Họ và tên</th>
                        <th>Giới tính</th>
                        <th>Năm sinh</th>
                        <th>Tuổi</th>
                        <th>HTML</th>
                        <th>CSS</th>
                        <th>PHP</th>
                        <th>Tổng</th>
                        <th>Xếp loại</th>
                        <th>Học bổng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <?php $student->showInfo(); ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
