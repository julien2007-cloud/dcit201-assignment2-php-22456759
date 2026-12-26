<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 4: Abstraction

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '10987654', 'Name' => 'Mensah, Ama', 'Lab 1' => 18, 'Lab 2' => 16.5],
    ['Student ID' => '10987655', 'Name' => 'Boateng, Kofi', 'Lab 1' => 14, 'Lab 2' => 19],
    ['Student ID' => '10987656', 'Name' => 'Owusu, Esi', 'Lab 1' => 20, 'Lab 2' => 17.5],
];

$title = 'DCIT 201 Lab Scores';
$date = '2026-12-26';

foreach ([new CsvExporter($title, $date), new MarkdownExporter($title, $date)] as $exporter) {
    echo '--- ' . $exporter::class . ' ---' . PHP_EOL;
    echo $exporter->export($rows);

    $path = saveReport($exporter, $rows, 'lab-scores');
    echo 'Saved: output/' . basename($path) . PHP_EOL . PHP_EOL;
}

echo '--- Cases that must fail ---' . PHP_EOL;

try {
    new ReportExporter($title, $date);
} catch (Error $e) {
    echo "ReportExporter: {$e->getMessage()}" . PHP_EOL;
}

try {
    (new CsvExporter($title, $date))->export([]);
} catch (InvalidArgumentException $e) {
    echo "No rows: {$e->getMessage()}" . PHP_EOL;
}
