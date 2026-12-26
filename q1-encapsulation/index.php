<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 1: Encapsulation

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function showAdd(StudentRecord $record, string $courseCode, float $score): void
{
    $result = $record->addScore($courseCode, $score) ? 'added' : 'rejected';
    echo "$courseCode, score $score: $result" . PHP_EOL;
}

$record = new StudentRecord('10987654', '  Ama Mensah  ');

echo '--- New record ---' . PHP_EOL;
echo "ID: {$record->studentId}" . PHP_EOL;
echo "Name: {$record->getName()}" . PHP_EOL;
echo "Courses: {$record->getCourseCount()}" . PHP_EOL;
echo "Average with no scores: {$record->getAverage()}" . PHP_EOL;

echo PHP_EOL . '--- Valid scores ---' . PHP_EOL;
showAdd($record, 'DCIT 201', 85);
showAdd($record, 'DCIT 203', 79.5);
showAdd($record, 'MATH 223', 62);
showAdd($record, 'STAT 221', 44);
showAdd($record, 'UGRC 210', 100);
showAdd($record, 'DCIT 205', 0);

echo PHP_EOL . '--- Rejected scores ---' . PHP_EOL;
showAdd($record, 'DCIT 207', 100.5);
showAdd($record, 'DCIT 207', -1);
showAdd($record, 'DCIT 201', 90);
showAdd($record, 'dcit 207', 70);
showAdd($record, 'DCIT207', 70);
showAdd($record, 'DCIT 2070', 70);

echo PHP_EOL . '--- Results ---' . PHP_EOL;
echo "Courses: {$record->getCourseCount()}" . PHP_EOL;
echo "Average: {$record->getAverage()}" . PHP_EOL;
echo "Score for DCIT 201: {$record->getScore('DCIT 201')}" . PHP_EOL;

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 221', 'DCIT 999'] as $courseCode) {
    echo "Grade for $courseCode: {$record->getGrade($courseCode)}" . PHP_EOL;
}

echo PHP_EOL . '--- Every grade boundary ---' . PHP_EOL;
$boundaries = new StudentRecord('10000001', 'Boundary Test');
foreach ([80, 75, 70, 65, 60, 55, 50, 45, 44] as $i => $score) {
    $courseCode = 'TEST 10' . $i;
    $boundaries->addScore($courseCode, $score);
    echo "$score: {$boundaries->getGrade($courseCode)}" . PHP_EOL;
}

echo PHP_EOL . '--- Changes that must fail ---' . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}" . PHP_EOL;
}

try {
    new StudentRecord('1234', 'Kofi Boateng');
} catch (InvalidArgumentException $e) {
    echo "Short ID: {$e->getMessage()}" . PHP_EOL;
}

// Breaking private or readonly throws an Error, not an Exception.
try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Reading scores: {$e->getMessage()}" . PHP_EOL;
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Changing the ID: {$e->getMessage()}" . PHP_EOL;
}

echo "After the failed changes: {$record->studentId}, {$record->getName()}" . PHP_EOL;
