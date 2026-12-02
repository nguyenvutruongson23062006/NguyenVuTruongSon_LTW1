# Lab 3 · PHP & MySQL

Website thực hành chạy bằng PHP, dùng Bootstrap 5 và các thành phần giao diện dùng chung. Mở `http://localhost/NguyenVuTruongSon_LTW1/Lab3/` khi Apache của XAMPP đang chạy.

## Cấu trúc

```text
Lab3/
├── index.php                 Trang chính, hai danh sách sản phẩm
├── about.php                 Giới thiệu website
├── index2.php                Danh sách đối tượng Student
├── test_include.php          Ví dụ các lệnh nhúng file
├── form-get.php              Biểu mẫu GET
├── form-post.php             Biểu mẫu POST và validation
├── includes/                 Header và footer dùng chung
├── functions/common.php      Hàm dùng chung
├── classes/Student.php       Lớp Student
└── assets/                   CSS và hình ảnh
```

## Function trong PHP

- Hàm gom một thao tác có thể đặt tên và gọi lại, giúp tránh lặp mã, chia chương trình thành phần nhỏ và bảo trì dễ hơn.
- Lab dùng **hàm tự định nghĩa** (`formatPrice`, `getTotalQuantity`, `getTotalPrice`, `showProductTable`) cùng hàm dựng sẵn như `number_format`, `array_sum`, `array_map` và `htmlspecialchars`.
- **Parameter** là biến được khai báo trong chữ ký hàm; **argument** là giá trị thực truyền vào lúc gọi. Trong `formatPrice($price, $currency = '', $decimals = 0)`, `$currency` là parameter còn `'VN'` là argument khi gọi `formatPrice(250000, 'VN', 2)`.
- Tham số mặc định là parameter có giá trị khởi tạo trong chữ ký hàm. Có thể gọi `formatPrice(250000)` mà không truyền tiền tệ và số chữ số thập phân; các lời gọi cũ vẫn chạy.
- `return` gửi kết quả từ hàm về nơi gọi để tiếp tục tính toán hoặc sử dụng. `echo` ghi nội dung vào đầu ra HTML; `showProductTable()` dùng `echo`/HTML để hiển thị và không trả về bảng.
- Tách hàm vào `functions/common.php` cho phép nhiều trang dùng lại cùng logic; `require_once` nạp tệp bắt buộc và tránh khai báo hàm lặp.

## Class và Object

- Dùng function cho thao tác độc lập, không cần lưu trạng thái của một thực thể. Dùng class/object khi dữ liệu và hành vi thuộc về các thực thể có cùng cấu trúc, ví dụ mỗi sinh viên có mã, điểm và các phép tính riêng.
- `$this` tham chiếu đến đối tượng hiện tại bên trong phương thức. `$this->fullName` truy cập thuộc tính `fullName` của đối tượng đó.
- Toán tử `->` truy cập thuộc tính hoặc gọi phương thức của một object, ví dụ `$student->getAverage()`.
- Tái sử dụng method giúp quy tắc (như tính điểm trung bình và xếp loại) được viết tại một nơi; các trang có thể gọi lại và kết quả nhất quán.
- Học bổng minh họa trong bài được quy ước là điểm trung bình từ 8.0 trở lên và không môn nào dưới 6.5.

## GET và POST

| Phương thức | Vị trí dữ liệu | Thường dùng khi |
| --- | --- | --- |
| GET | Query String trong URL; đọc bằng `$_GET` | Tìm kiếm, lọc, phân trang; kết quả có thể đánh dấu hoặc chia sẻ qua URL. |
| POST | Request Body; đọc bằng `$_POST` | Gửi biểu mẫu tạo/cập nhật dữ liệu hoặc dữ liệu không muốn đưa lên URL. |

POST không tự mã hóa dữ liệu. Khi cần bảo vệ thông tin, ứng dụng phải dùng HTTPS và các biện pháp xác thực/phân quyền phù hợp.

## Server-side validation

`form-post.php` kiểm tra request là POST, sau đó xác thực tên (không rỗng, tối thiểu 5 ký tự), tuổi (số nguyên 18–60), email, mã giới tính và lớp theo danh sách cho phép. Tất cả lỗi được gom trong `$errors`; khi có lỗi, biểu mẫu giữ lại dữ liệu đã nhập. Khi hợp lệ, trang hiển thị bản tóm tắt. Các giá trị xuất ra HTML đều được xử lý bằng `htmlspecialchars`.

## Thử nghiệm include/require

Trong `test_include.php`, bỏ chú thích và chạy từng ví dụ riêng để quan sát:

- `include` và `require` khi tệp tồn tại đều nhúng nội dung. Khi thiếu tệp, `include` phát cảnh báo và thường chạy tiếp; `require` gây lỗi nghiêm trọng và dừng.
- `include_once` và `require_once` chỉ nạp một tệp một lần trong cùng request; lần gọi lặp tiếp theo bị bỏ qua. Với tệp không tồn tại, chúng có hành vi lỗi tương ứng với `include` và `require`.
- Không nhúng `header.php` nhiều lần bằng `include` thường vì sẽ lặp cấu trúc HTML. Dùng `*_once` để minh họa nạp lặp an toàn.

## Chạy dự án

Đặt thư mục trong `htdocs`, khởi động Apache trong XAMPP và mở đường dẫn localhost tương ứng. Bootstrap được tải từ CDN nên cần kết nối mạng để có giao diện đầy đủ; phần PHP và CSS riêng vẫn nằm trong project.
