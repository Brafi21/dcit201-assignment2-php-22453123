<?php
declare(strict_types=1);

// Name: Brafi Banabas
// Student ID: 22453123
// Question 1: Encapsulation

require_once __DIR__ . '/StudentRecord.php'

function showResult(string $label, bool $actual, bool $expected): void
{
    echo $label . ': ' . ($actual ? 'true' : 'false') . PHP_EOL;
    if ($actual !== $expected) {
        throw new RuntimeException('Unexpected result: ' . $label);
    }
}
$record = new StudentRecord('22453123', ' Brafi Banabas ');
echo "Student: {$record->getName()} ({$record->studentId})" . PHP_EOL;
echo "Empty average: {$record->getAverage()}" . PHP_EOL;
<<<<<<< Updated upstream
showResult('DCIT 201 added', $record->addScore('DCIT 201', 82), true);
=======
showResult('DCIT 201 added', $record->addScore)('DCIT 201', 82), true);
>>>>>>> Stashed changes
showResult('MATH 121 added', $record->addScore('MATH 121', 74), true);
showResult('STAT 111 added', $record->addScore('STAT 111', 65), true);
showResult('Score above 100', $record->addScore('DCIT 202', 101), false);
showResult('Duplicate course', $record->addScore('DCIT 201', 90), false);
showResult('Bad course code', $record->addScore('dcit201', 80), false);
showResult('Negative score', $record->addScore('DCIT 202', -1), false);
echo "Courses: {$record->getCourseCount()}" . PHP_EOL;
echo "Average: " . number_format($record->getAverage(), 2) . PHP_EOL;
foreach (['DCIT 201', 'MATH 121', 'STAT 111', 'DCIT 999'] as $course) {
    echo "$course grade: {$record->getGrade($course)}" . PHP_EOL;
}
try {
    $record->setName('   ');
    throw new RuntimeException('Empty name unexpectedly accepted.');
} catch (InvalidArgumentException $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . PHP_EOL;
}
try {
    $unused = $record->scores;
    throw new RuntimeException('Private scores unexpectedly accessible.');
} catch (Error $e) {
    echo 'Private scores inaccessible: ' . $e->getMessage() . PHP_EOL;
}
try {
    $record->studentId = '12345678';
    throw new RuntimeException('Readonly ID unexpectedly changed.');
} catch (Error $e) {
    echo 'Readonly ID unchanged: ' . $e->getMessage() . PHP_EOL;
}
try {
    new StudentRecord('123', 'Test');
    throw new RuntimeException('Invalid ID unexpectedly accepted.');
} catch (InvalidArgumentException $e) {
    echo 'Invalid ID rejected: ' . $e->getMessage() . PHP_EOL;
}