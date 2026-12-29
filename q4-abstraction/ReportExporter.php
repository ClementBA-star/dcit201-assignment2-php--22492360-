// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 4 - Abstraction

<?php

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    // Abstract method for formatting headers
    abstract protected function formatHeader(array $columns): string;

    // Abstract method for formatting rows
    abstract protected function formatRow(array $row): string;

    // Format report footer
    protected function formatFooter(int $count): string
    {
        return "Number of records: " . $count
            . "\n" . $this->stamp($this->date);
    }

    // Final export method
    final public function export(array $rows): string
    {
        $lines = [];

        // Get column names from the first row
        $columns = !empty($rows)
            ? array_keys($rows[0])
            : [];

        // Add header
        $lines[] = $this->formatHeader($columns);

        // Add each data row
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        // Add footer
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }
}
