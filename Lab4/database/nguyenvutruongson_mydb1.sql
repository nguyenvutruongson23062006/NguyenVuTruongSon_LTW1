CREATE DATABASE IF NOT EXISTS nguyenvutruongson_mydb1
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE nguyenvutruongson_mydb1;

CREATE TABLE IF NOT EXISTS students (
    id INT NOT NULL AUTO_INCREMENT,
    studentcode VARCHAR(20) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    gender VARCHAR(10) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_students_studentcode (studentcode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS courses (
    id INT NOT NULL AUTO_INCREMENT,
    course_code VARCHAR(20) NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    credits INT NOT NULL,
    tuition_fee DECIMAL(10, 0) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_courses_course_code (course_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO students (studentcode, fullname, phone, gender) VALUES
    ('SV001', 'Nguyễn Minh Anh', '0901000001', 'Nữ'),
    ('SV002', 'Trần Quốc Bảo', '0901000002', 'Nam'),
    ('SV003', 'Lê Hoàng Chi', '0901000003', 'Nữ'),
    ('SV004', 'Phạm Đức Dũng', '0901000004', 'Nam'),
    ('SV005', 'Võ Thảo Giang', '0901000005', 'Nữ');

INSERT IGNORE INTO courses (course_code, course_name, credits, tuition_fee) VALUES
    ('PHP101', 'PHP và MySQL', 3, 2500000),
    ('WEB201', 'Thiết kế Web', 2, 1800000),
    ('DB301', 'Cơ sở dữ liệu', 3, 2200000),
    ('JAVA101', 'Lập trình Java', 4, 3000000),
    ('NET201', '.NET C#', 3, 2800000);
