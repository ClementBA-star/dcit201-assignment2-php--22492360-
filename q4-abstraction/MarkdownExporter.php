// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 4 - Abstraction

<?php

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    // Format Markdown header
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";

        $header .= "| " . implode(" | ", $columns) . " |\n";

        $header .= "| " . implode(
            " | ",
            array_fill(0, count($columns), "---")
        ) . " |";

        return $header;
    }

    // Format Markdown data row
    protected function formatRow(array $row): string
    {
        $values = array_map(
            function ($value): string {
                return str_replace(
                    "|",
                    "\\|",
                    (string) $value
                );
            },
            array_values($row)
        );

        return "| " . implode(" | ", $values) . " |";
    }

    // Return file extension
    public function getFileExtension(): string
    {
        return "md";
    }
}
