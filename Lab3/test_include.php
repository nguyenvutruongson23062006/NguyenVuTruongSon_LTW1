<?php
$pageTitle = 'Thử nghiệm nhúng file | CodeLab';
require __DIR__ . '/includes/header.php';
?>
<main class="container py-5">
    <section class="content-card bg-white p-4 p-lg-5">
        <p class="section-kicker">Thử nghiệm include</p>
        <h1 class="h2 fw-bold">Bốn cách nhúng tệp PHP</h1>
        <p class="text-secondary">
            Các câu lệnh thử được để trong chú thích để trang vẫn chạy bình thường.
            Bỏ chú thích từng khối để quan sát trường hợp thiếu tệp hoặc nhúng trùng.
        </p>
        <div class="alert alert-info">
            Ghi lại khác biệt quan sát được trong README.md.
        </div>
        <pre class="bg-light rounded p-3 mb-0"><code>// Mở chú thích từng nhóm một để quan sát kết quả.
// include: file có tồn tại, nhúng được; gọi hai lần sẽ hiển thị hai lần.
// include __DIR__ . '/includes/include-demo.php';
// include __DIR__ . '/includes/include-demo.php';
// include: file không tồn tại, phát warning nhưng thường chạy tiếp.
// include __DIR__ . '/includes/file-khong-ton-tai.php';

// require: file có tồn tại, nhúng được; gọi hai lần sẽ hiển thị hai lần.
// require __DIR__ . '/includes/include-demo.php';
// require __DIR__ . '/includes/include-demo.php';
// require: file không tồn tại, gây lỗi nghiêm trọng và dừng.
// require __DIR__ . '/includes/file-khong-ton-tai.php';

// include_once: file có tồn tại, lần gọi thứ hai được bỏ qua.
// include_once __DIR__ . '/includes/include-demo.php';
// include_once __DIR__ . '/includes/include-demo.php';
// include_once: file không tồn tại, warning nhưng thường chạy tiếp.
// include_once __DIR__ . '/includes/file-khong-ton-tai.php';

// require_once: file có tồn tại, lần gọi thứ hai được bỏ qua.
// require_once __DIR__ . '/includes/include-demo.php';
// require_once __DIR__ . '/includes/include-demo.php';
// require_once: file không tồn tại, lỗi nghiêm trọng và dừng.
// require_once __DIR__ . '/includes/file-khong-ton-tai.php';</code></pre>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
