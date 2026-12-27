<?php
declare(strict_types=1);

// Name: Brafi Banabas
// Student ID: 22453123
// Question 4: Abstraction Testing

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

// Create at least three student records
$rows = [
    [
        'Name' => 'Ama',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Name' => 'Kojo',
        'Course' => 'STAT 111',
        'Score' => 78
    ],
    [
        'Name' => 'Yaw',
        'Course' => 'DCIT 207',
        'Score' => 92
    ]
];

// Create both exporters
$date = date('Y-m-d');

$csvExporter = new CsvExporter('Student Scores', $date);
$markdownExporter = new MarkdownExporter('Student Scores', $date);

// Display CSV report
echo "CSV REPORT\n";
echo "----------\n";

echo $csvExporter->export($rows) . PHP_EOL;

// Display Markdown report
echo "\nMARKDOWN REPORT\n";
echo "---------------\n";

echo $markdownExporter->export($rows) . PHP_EOL;

// Save both reports
echo "\nSAVING REPORTS\n";
echo "--------------\n";

$csvPath = saveReport($csvExporter, $rows, 'student_scores');

$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    'student_scores'
);

echo "CSV saved to: " . $csvPath . PHP_EOL;
echo "Markdown saved to: " . $markdownPath . PHP_EOL;

// Test that abstract class cannot be instantiated
echo "\nTESTING ABSTRACT CLASS\n";
echo "----------------------\n";

try {
    $report = new ReportExporter('Test Report', $date);
} catch (Error $e) {
    echo "ReportExporter cannot be instantiated because it is abstract.\n";
}