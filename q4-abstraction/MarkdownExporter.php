<?php
declare(strict_types=1);

// Name: Brafi Banabas
// Student ID: 22453123
// Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . PHP_EOL;
        $header .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;
        $header .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(
            " | ",
            array_map(fn($value) => (string) $value, $row)
        ) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}