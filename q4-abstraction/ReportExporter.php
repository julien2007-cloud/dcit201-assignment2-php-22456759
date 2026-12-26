<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 4: Abstraction

declare(strict_types=1);

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date,
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. {$this->stamp($this->date)}\n";
    }

    // The order of the steps is the same for every exporter.
    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('There are no rows to export');
        }

        // The keys of the first row are the column names.
        $output = $this->formatHeader(array_keys(reset($rows)));

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        return $output . $this->formatFooter(count($rows));
    }
}
