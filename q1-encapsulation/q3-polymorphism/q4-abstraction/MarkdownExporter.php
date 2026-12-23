<?php
declare(strict_types=1);

// Name: Opoku Evans
// Student ID: 22460082
// Question: 4
require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . PHP_EOL . PHP_EOL;

        $output .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;

        $output .= "|";

        foreach ($columns as $column) {
            $output .= " --- |";
        }

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}