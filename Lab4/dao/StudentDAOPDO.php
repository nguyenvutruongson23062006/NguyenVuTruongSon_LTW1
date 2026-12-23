<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/DatabasePDO.php';
require_once __DIR__ . '/../models/Student.php';

class StudentDAOPDO
{
    private PDO $connection;

    public function __construct()
    {
        $this->connection = DatabasePDO::getConnection();
    }

    public function close(): void
    {
        unset($this->connection);
    }

    /** @return Student[] */
    public function getAll(): array
    {
        $statement = $this->connection->query(
            'SELECT id, studentcode, fullname, phone, gender, created_at
             FROM students ORDER BY id DESC'
        );

        return $this->mapStudents($statement->fetchAll());
    }

    public function getById(int $id): ?Student
    {
        $statement = $this->connection->prepare(
            'SELECT id, studentcode, fullname, phone, gender, created_at
             FROM students WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        return $row ? $this->mapStudent($row) : null;
    }

    /** @return Student[] */
    public function search(string $keyword): array
    {
        if (trim($keyword) === '') {
            return $this->getAll();
        }

        $statement = $this->connection->prepare(
            'SELECT id, studentcode, fullname, phone, gender, created_at
             FROM students WHERE fullname LIKE :keyword ORDER BY id DESC'
        );
        $statement->execute(['keyword' => '%' . $keyword . '%']);

        return $this->mapStudents($statement->fetchAll());
    }

    public function insert(Student $student): bool
    {
        $statement = $this->connection->prepare(
            'INSERT INTO students (studentcode, fullname, phone, gender)
             VALUES (:studentCode, :fullName, :phone, :gender)'
        );

        return $statement->execute($this->studentParameters($student));
    }

    public function update(Student $student): bool
    {
        if ($student->id === null) {
            return false;
        }

        $parameters = $this->studentParameters($student);
        $parameters['id'] = $student->id;
        $statement = $this->connection->prepare(
            'UPDATE students
             SET studentcode = :studentCode,
                 fullname = :fullName,
                 phone = :phone,
                 gender = :gender
             WHERE id = :id'
        );

        return $statement->execute($parameters);
    }

    public function delete(int $id): bool
    {
        $statement = $this->connection->prepare(
            'DELETE FROM students WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        return $statement->rowCount() === 1;
    }

    /** @param array<string, mixed> $row */
    private function mapStudent(array $row): Student
    {
        $student = new Student(
            (string) $row['studentcode'],
            (string) $row['fullname'],
            $row['phone'] !== null ? (string) $row['phone'] : null,
            (string) $row['gender']
        );
        $student->id = (int) $row['id'];
        $student->createdAt = isset($row['created_at'])
            ? (string) $row['created_at']
            : null;

        return $student;
    }

    /** @param array<string, mixed> $rows
     *  @return Student[]
     */
    private function mapStudents(array $rows): array
    {
        return array_map(fn(array $row): Student => $this->mapStudent($row), $rows);
    }

    /** @return array<string, int|string|null> */
    private function studentParameters(Student $student): array
    {
        return [
            'studentCode' => $student->studentCode,
            'fullName' => $student->fullName,
            'phone' => $student->phone,
            'gender' => $student->gender,
        ];
    }
}
