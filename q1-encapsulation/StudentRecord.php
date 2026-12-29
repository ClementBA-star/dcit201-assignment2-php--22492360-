// Name: Asare Boamah Clement
// Student ID: 22492360
// Question: 1 - Encapsulation


<?php

class StudentRecord
{
    // Private array for storing course scores
    private array $scores = [];

    // Constructor using property promotion
    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        // Validate student ID
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException(
                "Student ID must contain exactly 8 digits."
            );
        }

        // Validate and initialize student name
        $this->setName($name);
    }

    // Set student name
    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException(
                "Student name cannot be empty."
            );
        }

        $this->name = $name;
    }

    // Get student name
    public function getName(): string
    {
        return $this->name;
    }

    // Add a course score
    public function addScore(
        string $courseCode,
        float $score
    ): bool {

        // Validate course code
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        // Validate score range
        if (!is_finite($score) || $score < 0 || $score > 100) {
            return false;
        }

        // Prevent duplicate courses
        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        // Store score using course code as key
        $this->scores[$courseCode] = $score;

        return true;
    }

    // Get score for a particular course
    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    // Get total number of courses
    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    // Calculate average score
    public function getAverage(): float
    {
        if (empty($this->scores)) {
            return 0.0;
        }

        $average = array_sum($this->scores) / count($this->scores);

        return round($average, 2);
    }

    // Determine course grade using match expression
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
