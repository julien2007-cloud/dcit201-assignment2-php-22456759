<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 4: Abstraction

declare(strict_types=1);

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map($this->escape(...), $row)) . "\n";
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    // A value containing a comma, quote or new line must be put in quotes,
    // otherwise a spreadsheet would split it into two cells.
    private function escape(string|int|float $value): string
    {
        $value = (string) $value;

        if (strpbrk($value, ",\"\n") === false) {
            return $value;
        }

        return '"' . str_replace('"', '""', $value) . '"';
    }
}
