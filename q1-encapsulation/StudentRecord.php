<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 1: Encapsulation

declare(strict_types=1);

class StudentRecord
{
    // Course code => score, for example 'DCIT 201' => 85.0
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name,
    ) {
        if (preg_match('/^\d{8}\z/', $studentId) !== 1) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits');
        }

        // Use the setter so that the constructor follows the same name rules.
        $this->setName($name);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty');
        }

        $this->name = $name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // 4 capital letters, a space and 3 digits
        if (preg_match('/^[A-Z]{4} \d{3}\z/', $courseCode) !== 1) {
            return false;
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (isset($this->scores[$courseCode])) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    // Returns null when the course has not been added.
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
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        // Only the lower limits are checked, so a score such as 79.5 is still a B+.
        return match (true) {
            $score === null => 'N/A',
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}
