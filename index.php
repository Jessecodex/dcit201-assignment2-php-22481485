<?php
// Name: Gyimah Jesse Kofi
// Student ID: 22481485
// Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

$rows = [
    ["ID" => "10000001", "Name" => "Ama Mensah", "Score" => 78],
    ["ID" => "10000002", "Name" => "Kofi Boateng", "Score" => 65],
    ["ID" => "10000003", "Name" => "Efua Arthur", "Score" => 88],
];

$date = date("Y-m-d");
$exporters = [
    new CsvExporter("Lab Scores", $date),
    new MarkdownExporter("Lab Scores", $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo "Saved to " . saveReport($exporter, $rows, "lab-scores") . "\n\n";
}

try {
    new ReportExporter("Test", $date);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
