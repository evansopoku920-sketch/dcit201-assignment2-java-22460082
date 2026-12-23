<?php
declare(strict_types=1);

// Name: Opoku Evans
// Student ID: 22460082
// Question: 4
require_once 'Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $folder = __DIR__ . '/output';

    // Create output folder if it does not exist
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $filename = $basename . "." . $e->getFileExtension();

    $filepath = $folder . "/" . $filename;

    // Save report
    $result = file_put_contents(
        $filepath,
        $e->export($rows)
    );

    if ($result === false) {
        throw new RuntimeException("Unable to save report.");
    }

    return "output/" . $filename;
}