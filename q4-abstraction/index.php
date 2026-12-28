<?php
// Agyekum Leslie  Student ID: 22459827  Question 4

declare(strict_types=1);

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';


function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = 'output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $path = "{$dir}/{$basename}.{$e->getFileExtension()}";
    file_put_contents($path, $e->export($rows));

    return $path;
}

echo " Question 4: Report Exporters Abstraction Test ";

$rows = [
    ['Student ID' => '22459827', 'Name' => 'Agyekum Leslie', 'Score' => 88, 'Grade' => 'A'],
    ['Student ID' => '22451102', 'Name' => 'Ama Mensah', 'Score' => 76, 'Grade' => 'B+'],
    ['Student ID' => '22453390', 'Name' => 'Kwame Boateng', 'Score' => 64, 'Grade' => 'C'],
];

$csvExporter = new CsvExporter("DCIT 201 Lab Scores", "2026-12-28");
$mdExporter = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-28");

echo "CSV Export\n";
echo $csvExporter->export($rows) . "\n\n";

echo "Markdown Export \n";
echo $mdExporter->export($rows) . "\n\n";

$csvPath = saveReport($csvExporter, $rows, "lab_scores");
$mdPath = saveReport($mdExporter, $rows, "lab_scores");

echo "Saved CSV file to: {$csvPath}\n";
echo "Saved Markdown file to: {$mdPath}\n\n";

try {
    $exporter = new ReportExporter("Invalid", "2026-12-28");
} catch (Throwable $e) {
    echo "Caught abstract instantiation: " . $e->getMessage() . "\n";
}
