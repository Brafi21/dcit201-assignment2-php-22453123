<?php
declare(strict_types=1);

// Name: Brafi Banabas
// Student ID: 22453123
// Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $outputFolder = __DIR__ . '/output';

    // Create output folder if it does not exist
    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    // Create the filename
    $filePath = $outputFolder . '/'
        . $basename . '.'
        . $e->getFileExtension();

    // Save the report
    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}