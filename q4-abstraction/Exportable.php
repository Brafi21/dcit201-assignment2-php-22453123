<?php
declare(strict_types=1);

// Name: Brafi Banabas
// Student ID: 22453123
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}