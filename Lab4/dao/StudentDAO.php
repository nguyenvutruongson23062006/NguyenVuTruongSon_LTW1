<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Student.php';

class StudentDAO
{
    private mysqli $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->getConnection();
    }

    /** @return Student[] */
    public function getAll(): array
    {
        $sql = 'SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students ORDER BY id DESC';
        $result = $this->connection->query($sql);
        $students = [];

        while ($row = $result->fetch_assoc()) {
            $students[] = $this->makeStudent($row);
        }

        return $students;
    }

    public function getById(int $id): ?Student
    {
        $sql = 'SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students WHERE id = ?';
        $statement = $this->connection->prepare($sql);
        $statement->bind_param('i', $id);
        $statement->execute();

        $row = $statement->get_result()->fetch_assoc();
        $statement->close();

        return $row ? $this->makeStudent($row) : null;
    }

    public function insert(Student $student): bool
    {
        $sql = 'INSERT INTO students (studentcode, fullname, phone, gender)
                VALUES (?, ?, ?, ?)';
        $statement = $this->connection->prepare($sql);
        $statement->bind_param(
            'ssss',
            $student->studentCode,
            $student->fullName,
            $student->phone,
            $student->gender
        );

        $success = $statement->execute();
        $statement->close();

        return $success;
    }

    public function update(int $id, Student $student): bool
    {
        $sql = 'UPDATE students
                SET studentcode = ?, fullname = ?, phone = ?, gender = ?
                WHERE id = ?';
        $statement = $this->connection->prepare($sql);
        $statement->bind_param(
            'ssssi',
            $student->studentCode,
            $student->fullName,
            $student->phone,
            $student->gender,
            $id
        );

        $success = $statement->execute();
        $statement->close();

        return $success;
    }

    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM students WHERE id = ?';
        $statement = $this->connection->prepare($sql);
        $statement->bind_param('i', $id);

        $success = $statement->execute() && $statement->affected_rows === 1;
        $statement->close();

        return $success;
    }

    public function close(): void
    {
        $this->connection->close();
    }

    /** @param array<string, mixed> $row */
    private function makeStudent(array $row): Student
    {
        $student = new Student(
            (string) $row['studentcode'],
            (string) $row['fullname'],
            $row['phone'] !== null ? (string) $row['phone'] : null,
            (string) $row['gender']
        );
        $student->id = (int) $row['id'];
        $student->createdAt = $row['created_at'] !== null
            ? (string) $row['created_at']
            : null;

        return $student;
    }
}
