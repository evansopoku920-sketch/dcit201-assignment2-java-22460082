<?php
// Name: Opoku Evans
// Student ID: 22460082
// Question: 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';
echo "<h2>STUDENT LAB SCORES REPORT</h2>";

// Student records
$rows = [
    [
        "Student ID" => "12345678",
        "Name" => "Evans Opoku",
        "Score" => 85
    ],
    [
        "Student ID" => "12345679",
        "Name" => "John Mensah",
        "Score" => 76
    ],
    [
        "Student ID" => "12345680",
        "Name" => "Mary Owusu",
        "Score" => 92
    ]
];

// Create exporters
$csv = new CsvExporter(
    "Student Lab Scores",
    date("Y-m-d")
);

$markdown = new MarkdownExporter(
    "Student Lab Scores",
    date("Y-m-d")
);

// Export CSV
echo "<h3>CSV REPORT</h3>";

$csvReport = $csv->export($rows);

echo "<pre>" . htmlspecialchars($csvReport) . "</pre>";

// Export Markdown
echo "<h3>MARKDOWN REPORT</h3>";

$markdownReport = $markdown->export($rows);

echo "<pre>" . htmlspecialchars($markdownReport) . "</pre>";

// Save both reports
echo "<h3>Saving Reports</h3>";

try {

    $csvPath = saveReport($csv, $rows, "student_scores");

    echo "CSV saved: " . $csvPath . "<br>";

    $markdownPath = saveReport(
        $markdown,
        $rows,
        "student_scores"
    );

    echo "Markdown saved: " . $markdownPath . "<br>";

} catch (Exception $e) {

    echo "Error: " . $e->getMessage();
}

// Test abstract class
echo "<h3>Testing Abstraction</h3>";

try {

    $test = new ReportExporter(
        "Test Report",
        date("Y-m-d")
    );

} catch (Error $e) {

    echo "Abstract class cannot be instantiated: ";
    echo $e->getMessage();
}