<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 4: Abstraction

declare(strict_types=1);

// Saves the export as output/<basename>.<extension> and returns the file path.
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $path = "$folder/$basename.{$e->getFileExtension()}";
    file_put_contents($path, $e->export($rows));

    return $path;
}
