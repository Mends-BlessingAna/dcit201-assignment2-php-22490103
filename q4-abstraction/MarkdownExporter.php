<?php
declare(strict_types=1);

// Name: Mends Blessing Ana
// Student ID: 22490103
// Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# " . $this->title;

        $header = "| " . implode(" | ", $columns) . " |";

        $separator = "| "
            . implode(" | ", array_fill(0, count($columns), "---"))
            . " |";

        return $heading . "\n\n" . $header . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            function ($value): string {
                return str_replace("|", "\\|", (string) $value);
            },
            array_values($row)
        );

        return "| " . implode(" | ", $values) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}