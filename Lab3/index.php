<?php
$pageTitle = 'Trang chủ | LTW1 Lab 3';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/functions/common.php';
$laptops = [
    ['id' => 'LT01', 'proname' => 'Laptop ASUS Vivobook 15', 'quantity' => 8, 'price' => 14500000],
    ['id' => 'LT02', 'proname' => 'Laptop Lenovo IdeaPad Slim 5', 'quantity' => 6, 'price' => 18200000],
    ['id' => 'LT03', 'proname' => 'Laptop HP Pavilion 14', 'quantity' => 5, 'price' => 16900000],
    ['id' => 'LT04', 'proname' => 'MacBook Air 13 inch', 'quantity' => 4, 'price' => 25900000],
    ['id' => 'LT05', 'proname' => 'Laptop Acer Aspire 7', 'quantity' => 7, 'price' => 15900000],
    ['id' => 'LT06', 'proname' => 'Laptop Dell Inspiron 14', 'quantity' => 3, 'price' => 17600000],
    ['id' => 'LT07', 'proname' => 'Laptop MSI Modern 15', 'quantity' => 5, 'price' => 15400000],
    ['id' => 'LT08', 'proname' => 'Laptop ASUS TUF Gaming', 'quantity' => 2, 'price' => 22900000],
    ['id' => 'LT09', 'proname' => 'Laptop Lenovo LOQ 15', 'quantity' => 4, 'price' => 21500000],
    ['id' => 'LT10', 'proname' => 'Laptop Acer Swift Go 14', 'quantity' => 3, 'price' => 19800000],
];
$accessories = [
    ['id' => 'PK01', 'proname' => 'Chuột không dây Logitech M331', 'quantity' => 18, 'price' => 390000],
    ['id' => 'PK02', 'proname' => 'Bàn phím cơ Keychron C1', 'quantity' => 10, 'price' => 1290000],
    ['id' => 'PK03', 'proname' => 'Tai nghe Sony WH-CH520', 'quantity' => 8, 'price' => 1190000],
    ['id' => 'PK04', 'proname' => 'USB SanDisk 64GB', 'quantity' => 25, 'price' => 180000],
    ['id' => 'PK05', 'proname' => 'Đế tản nhiệt Cooler Master', 'quantity' => 9, 'price' => 650000],
    ['id' => 'PK06', 'proname' => 'Webcam Logitech C270', 'quantity' => 6, 'price' => 790000],
    ['id' => 'PK07', 'proname' => 'Hub USB-C 6 trong 1', 'quantity' => 11, 'price' => 850000],
    ['id' => 'PK08', 'proname' => 'Lót chuột gaming cỡ lớn', 'quantity' => 20, 'price' => 220000],
    ['id' => 'PK09', 'proname' => 'Túi chống sốc 14 inch', 'quantity' => 13, 'price' => 310000],
    ['id' => 'PK10', 'proname' => 'Sạc GaN USB-C 65W', 'quantity' => 7, 'price' => 990000],
];
?>
<main class="container py-4 py-lg-5">
    <section class="hero-panel p-4 p-md-5 mb-4">
        <div class="hero-content">
            <p class="eyebrow mb-2">Lập trình Web 1 · PHP &amp; MySQL</p>
            <h1 class="h2 fw-bold mb-3">Bài thực hành Lab 3</h1>
            <p class="mb-3">Tổ chức mã nguồn, sử dụng hàm và lớp, xử lý biểu mẫu với PHP.</p>
            <a class="btn btn-primary" href="index2.php">Xem danh sách sinh viên</a>
        </div>
    </section>
    <section class="mb-4"><h2 class="h4 fw-bold mb-3">Nội dung thực hành</h2><div class="row g-3">
        <?php
        $topics = [
            ['01', 'Tái sử dụng giao diện', 'Tách header và footer thành các thành phần dùng chung.'],
            ['02', 'Hàm PHP', 'Định dạng giá và tổng hợp danh sách sản phẩm bằng hàm.'],
            ['03', 'Class và Object', 'Quản lý thông tin sinh viên qua lớp Student.'],
            ['04', 'Form và kiểm tra dữ liệu', 'Nhận dữ liệu GET, POST và xác thực ở phía máy chủ.'],
        ];
        foreach ($topics as [$num, $title, $desc]):
        ?>
        <div class="col-sm-6 col-xl-3">
            <article class="card feature-card h-100">
                <div class="card-body p-3">
                    <div class="feature-icon mb-2"><?= $num ?></div>
                    <h3 class="h6 fw-bold"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="text-secondary small mb-0">
                        <?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>
            </article>
        </div>
        <?php endforeach; ?>
    </div></section>
    <section class="mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <h2 class="h4 fw-bold mb-0">Danh sách sản phẩm</h2>
            <span class="text-secondary small">Hai nhóm, mỗi nhóm 10 sản phẩm</span>
        </div>
        <div class="content-card bg-white p-3 mb-3">
            <?php showProductTable($laptops, 'Laptop'); ?>
        </div>
        <div class="content-card bg-white p-3">
            <?php showProductTable($accessories, 'Phụ kiện máy tính', 'VN', 2); ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
