# Lab 4 · Kết nối và truy vấn cơ sở dữ liệu

Ứng dụng quản lý sinh viên có bản MySQLi của Lab 4 và bản PDO của Lab 5. Các câu lệnh thêm, sửa, xóa và tìm kiếm dùng Prepared Statement.

## Cấu trúc thư mục

```text
Lab4/
├── index.php
├── student_index.php
├── student_detail.php
├── student_add.php
├── student_edit.php
├── student_delete.php
├── config/Database.php
├── models/Student.php
├── dao/StudentDAO.php
├── dao/StudentDAOPDO.php
├── config/DatabasePDO.php
├── functions/student_validation.php
├── includes/
├── assets/style.css
├── database/nguyenvutruongson_mydb1.sql
└── testPDO/
    ├── test-pdo.php
    ├── test-pdo1.php ... test-pdo5.php
    └── data/student_db.sqlite (được tạo khi chạy SQLite)
```

## Cài đặt và chạy bằng XAMPP

1. Chép thư mục `Lab4` vào `htdocs` cùng project.
2. Mở XAMPP và bật **Apache** cùng **MySQL**.
3. Mở `http://localhost/phpmyadmin`.
4. Chọn **Import**, chọn `database/nguyenvutruongson_mydb1.sql`, rồi bấm **Import**.
5. Mở `http://localhost/NguyenVuTruongSon_LTW1/Lab4/`.
6. Chọn **Sinh viên** để xem dữ liệu. Thử thêm, xem chi tiết, sửa hoặc xóa một sinh viên.

Mặc định `config/Database.php` và `config/DatabasePDO.php` dùng `localhost`, cổng `3306`, tài khoản `root`, mật khẩu rỗng và database `nguyenvutruongson_mydb1`. Nếu MySQL trên máy trường có cấu hình khác, cập nhật thông tin trong file kết nối tương ứng.

## Lab 5 · PDO

Ứng dụng quản lý sinh viên hiện dùng `StudentDAOPDO`; `StudentDAO.php` được giữ lại làm ví dụ MySQLi của Lab 4. Cả hai dùng chung model `Student` và database MySQL.

- `testPDO/test-pdo1.php`: kết nối MySQL, truy vấn sinh viên, bắt lỗi và giải phóng statement/kết nối trong `finally`.
- `testPDO/test-pdo2.php`: liệt kê PDO drivers, tạo `data/student_db.sqlite`, bảng và năm dòng dữ liệu SQLite. Script có thể chạy lại mà không thêm bản ghi trùng.
- `testPDO/test-pdo3.php`: tìm kiếm họ tên bằng GET, `LIKE` và named parameter `:keyword`; để trống tìm toàn bộ danh sách. Kết quả được ánh xạ thành các object `Student`.
- `testPDO/test-pdo4.php`: tiếp tục chức năng tìm kiếm, đồng thời cho phép thêm/sửa/xóa bằng Prepared Statement và named parameters.
- `testPDO/test-pdo5.php`: ví dụ DSN và xử lý kết nối SQL Server. XAMPP cần PDO_SQLSRV tương thích và một SQL Server đang chạy để kết nối thành công.

Mở `http://localhost/NguyenVuTruongSon_LTW1/Lab4/testPDO/test-pdo.php` để chọn các bài thử PDO. `PDO::ATTR_ERRMODE` chọn cách báo lỗi; `PDO::ERRMODE_EXCEPTION` yêu cầu PDO ném exception để `try/catch` xử lý. `query()` chạy SQL không có tham số; `prepare()`/`execute()` chạy câu lệnh có tham số. `fetchAll(PDO::FETCH_ASSOC)` lấy các dòng thành mảng kết hợp. Với SQLite, bật `pdo_sqlite` trong `php.ini` và khởi động lại Apache nếu driver chưa xuất hiện.

### PDO với MySQL và SQLite

Cả hai dùng đối tượng `PDO`, `PDOStatement`, `prepare()`, `execute()` và `fetch()` để truy vấn. Khác nhau ở DSN và cách cấu hình: MySQL cần host/cổng/tên database/tài khoản, SQLite dùng `sqlite:` cùng đường dẫn đến một file và không cần server database riêng. SQLite thường tự tạo file khi kết nối nếu file chưa tồn tại.

### MySQLi và PDO

MySQLi chỉ hỗ trợ MySQL/MariaDB và có giao diện Procedural lẫn Object-Oriented. PDO có một API thống nhất cho nhiều driver (MySQL, SQLite, SQL Server, ...); DSN thay đổi theo driver. `StudentDAO.php` minh họa MySQLi, còn `StudentDAOPDO.php` triển khai cùng thao tác với PDO.

## Database mẫu

File SQL tạo database `nguyenvutruongson_mydb1` với collation `utf8mb4_unicode_ci`, bảng `students`, bảng `courses` và dữ liệu mẫu. Bảng `students` có mã số tự tăng làm khóa chính, mã sinh viên duy nhất, họ tên, số điện thoại, giới tính và thời điểm tạo. Bảng `courses` chứa mã/tên học phần, số tín chỉ, học phí và thời điểm tạo.

## MySQL và phpMyAdmin

- **MySQL** là hệ quản trị cơ sở dữ liệu lưu trữ và truy vấn dữ liệu.
- **phpMyAdmin** là ứng dụng web để quản lý MySQL bằng giao diện, ví dụ tạo database, chạy SQL, xem bảng và nhập/xuất dữ liệu.

## Các khái niệm dữ liệu

- **Database** chứa các bảng liên quan.
- **Table** lưu nhiều bản ghi theo cùng cấu trúc cột.
- **Record** là một dòng dữ liệu trong bảng.
- **Field** là một cột/giá trị mô tả thuộc tính của bản ghi.
- **PRIMARY KEY** định danh duy nhất mỗi bản ghi.
- **AUTO_INCREMENT** tự tăng giá trị số của khóa chính khi thêm bản ghi.
- **UNIQUE** ngăn các bản ghi dùng trùng giá trị ở cột đó; bài này dùng cho `studentcode`.

## MySQLi và truy xuất kết quả

- MySQLi **Procedural** gọi hàm và truyền kết nối làm tham số, ví dụ `mysqli_query($connection, $sql)`.
- MySQLi **Object-Oriented** gọi phương thức trên đối tượng, ví dụ `$connection->query($sql)`. Lab này dùng cách hướng đối tượng.
- `fetch_assoc()` lấy từng dòng kết quả dưới dạng mảng kết hợp, thuận tiện khi xử lý từng bản ghi trong vòng lặp.
- `fetch_all(MYSQLI_ASSOC)` lấy tất cả các dòng thành một mảng kết hợp trong một lần gọi. Với lượng dữ liệu lớn, lấy từng dòng giúp tránh giữ toàn bộ kết quả trong bộ nhớ.
- Prepared Statement dùng dấu `?` làm vị trí tham số; `bind_param()` gắn dữ liệu vào câu SQL, giúp tách dữ liệu khỏi câu lệnh và hạn chế SQL Injection.

## Export và Import

- **Export** tạo bản sao dữ liệu/cấu trúc database ra file, thường là `.sql`, để lưu trữ hoặc chuyển máy.
- **Import** chạy file dump để khôi phục database, bảng và dữ liệu.

Trong phpMyAdmin, chọn database rồi **Export** để tải file SQL. Để khôi phục, chọn **Import**, chọn file SQL rồi chạy. File mẫu của bài có thể được nhập lại; `INSERT IGNORE` tránh thêm trùng các mã mẫu đã có.

## GitHub

Kiểm tra `git config user.name`, `git config user.email`, `git remote -v` và `git status`. Sau đó tự thêm, commit và push theo repository của bạn:

```bash
git add .
git commit -m "Lab 4 - MySQLi student CRUD"
git push origin main
```
