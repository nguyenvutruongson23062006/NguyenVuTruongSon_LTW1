<?php
declare(strict_types=1);

class Student
{
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;

    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp
    ) {
        $this->studentId = $studentId;
        $this->fullName = $fullName;
        $this->gender = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss = $scoreCss;
        $this->scorePhp = $scorePhp;
    }

    public function getTotalScore(): float
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }

    public function getAge(): int
    {
        return (int) date('Y') - $this->birthYear;
    }

    public function getAverage(): float
    {
        return $this->getTotalScore() / 3;
    }

    public function getRank(): string
    {
        $average = $this->getAverage();
        if ($average >= 9.0) {
            return 'Xuất sắc';
        }
        if ($average >= 8.0) {
            return 'Giỏi';
        }
        if ($average >= 6.5) {
            return 'Khá';
        }
        if ($average >= 5.0) {
            return 'Trung bình';
        }
        return 'Yếu';
    }

    public function getScholarship(): bool
    {
        $averageIsHighEnough = $this->getAverage() >= 8.0;
        $allScoresAreHighEnough = min($this->scoreHtml, $this->scoreCss, $this->scorePhp) >= 6.5;

        return $averageIsHighEnough && $allScoresAreHighEnough;
    }

    public function showInfo(): void
    {
        echo '<tr>';
        foreach ([$this->studentId, $this->fullName, $this->gender] as $value) {
            echo '<td>' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '</td>';
        }

        echo '<td>' . $this->birthYear . '</td>';
        echo '<td>' . $this->getAge() . '</td>';
        echo '<td>' . number_format($this->scoreHtml, 1) . '</td>';
        echo '<td>' . number_format($this->scoreCss, 1) . '</td>';
        echo '<td>' . number_format($this->scorePhp, 1) . '</td>';
        echo '<td class="fw-semibold">' . number_format($this->getTotalScore(), 1) . '</td>';
        echo '<td>' . htmlspecialchars($this->getRank(), ENT_QUOTES, 'UTF-8') . '</td>';

        if ($this->getScholarship()) {
            echo '<td><span class="badge text-bg-success">Đủ điều kiện</span></td>';
        } else {
            echo '<td><span class="badge text-bg-light">—</span></td>';
        }

        echo '</tr>';
    }
}
