<?php
// Name: ADDY JULIEN OBOE
// Student ID: 22456759
// Question 4: Abstraction

declare(strict_types=1);

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n" . $this->formatRow($columns) . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . " |\n";
    }

    // Markdown needs a blank line to end the table before the footer.
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
