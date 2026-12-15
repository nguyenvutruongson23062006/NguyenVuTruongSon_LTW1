# Lab 4 · Kết nối và truy vấn cơ sở dữ liệu

Ứng dụng PHP dùng MySQLi hướng đối tượng để xem, thêm, sửa và xóa sinh viên. Các câu lệnh thêm, sửa, xóa và tìm theo ID đều dùng Prepared Statement.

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
├── functions/student_validation.php
├── includes/
├── assets/style.css
└── database/nguyenvutruongson_mydb1.sql
```

## Cài đặt và chạy bằng XAMPP

1. Chép thư mục `Lab4` vào `htdocs` cùng project.
2. Mở XAMPP và bật **Apache** cùng **MySQL**.
3. Mở `http://localhost/phpmyadmin`.
4. Chọn **Import**, chọn `database/nguyenvutruongson_mydb1.sql`, rồi bấm **Import**.
5. Mở `http://localhost/NguyenVuTruongSon_LTW1/Lab4/`.
6. Chọn **Sinh viên** để xem dữ liệu. Thử thêm, xem chi tiết, sửa hoặc xóa một sinh viên.

Mặc định `config/Database.php` dùng `localhost`, cổng `3306`, tài khoản `root`, mật khẩu rỗng và database `nguyenvutruongson_mydb1`. Nếu MySQL trên máy trường có cấu hình khác, cập nhật các thuộc tính trong file này.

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
