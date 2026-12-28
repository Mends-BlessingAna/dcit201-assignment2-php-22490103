<?php
declare(strict_types=1);

// Name: Mends Blessing Ana
// Student ID: 22490103
// Question 4: Abstraction - Test Program

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $directory = __DIR__ . "/output";

    if (!is_dir($directory)) {
        if (!mkdir($directory, 0777, true)) {
            throw new RuntimeException(
                "Unable to create output directory."
            );
        }
    }

    $filename = $basename . "." . $e->getFileExtension();

    $path = $directory . "/" . $filename;

    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Unable to save report.");
    }

    return "output/" . $filename;
}

echo "=== LAB SCORE REPORT EXPORTERS ===\n";

$rows = [
    [
        "Student ID" => "10000001",
        "Name" => "Brooke Davis",
        "Score" => 85
    ],
    [
        "Student ID" => "10000002",
        "Name" => "Jamie Scott",
        "Score" => 78
    ],
    [
        "Student ID" => "10000003",
        "Name" => "Haley James Scott",
        "Score" => 96
    ],
    [
        "Student ID" => "10000004",
        "Name" => "Nathan Scott",
        "Score" => 82
    ]
];

$csvExporter = new CsvExporter(
    "DCIT 201 Lab Scores",
    "2026-12-28"
);

$markdownExporter = new MarkdownExporter(
    "DCIT 201 Lab Scores",
    "2026-12-28"
);

echo "\nCSV Report:\n";
echo $csvExporter->export($rows);

echo "\nMarkdown Report:\n";
echo $markdownExporter->export($rows);

echo "\nSaving reports:\n";

echo "CSV saved to: "
    . saveReport($csvExporter, $rows, "lab_scores") . "\n";

echo "Markdown saved to: "
    . saveReport($markdownExporter, $rows, "lab_scores") . "\n";

echo "\nTesting abstract class instantiation:\n";

try {
    $report = new ReportExporter(
        "Test Report",
        "2026-12-28"
    );
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}