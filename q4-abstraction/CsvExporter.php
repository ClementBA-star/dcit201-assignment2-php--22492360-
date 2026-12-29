// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 4 - Abstraction

<?php

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    // Format CSV header
    protected function formatHeader(array $columns): string
    {
        return $this->csvLine($columns);
    }

    // Format CSV data row
    protected function formatRow(array $row): string
    {
        return $this->csvLine(array_values($row));
    }

    // Format CSV values safely
    private function csvLine(array $values): string
    {
        $escaped = array_map(
            function ($value): string {
                $value = (string) $value;

                return '"' . str_replace('"', '""', $value) . '"';
            },
            $values
        );

        return implode(",", $escaped);
    }

    // Return file extension
    public function getFileExtension(): string
    {
        return "csv";
    }
}
