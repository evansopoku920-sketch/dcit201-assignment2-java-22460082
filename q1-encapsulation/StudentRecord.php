<?php
declare(strict_types=1);

// Name: Opoku Evans
// Student ID: 22460082
// Question: 1

class StudentRecord
{
    public readonly string $studentId;
    private string $name;
    private array $scores = [];

    public function __construct(string $studentId, string $name)
    {
        if (!preg_match('/^[0-9]{8}$/', $studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits.");
        }

        $this->studentId = $studentId;
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException("Name cannot be empty.");
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // Validate course code
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/', $courseCode)) {
            return false;
        }

        // Validate score
        if ($score < 0 || $score > 100) {
            return false;
        }

        // Prevent duplicate courses
        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;

        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if (count($this->scores) === 0) {
            return 0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return "N/A";
        }

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F"
        };
    }
} 