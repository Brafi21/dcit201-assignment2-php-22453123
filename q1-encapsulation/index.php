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
