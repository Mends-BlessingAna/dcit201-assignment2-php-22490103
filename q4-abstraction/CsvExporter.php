<?php
declare(strict_types=1);

// Name: Mends Blessing Ana
// Student ID: 22490103
// Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    private function toCsv(array $values): string
    {
        $formatted = [];

        foreach ($values as $value) {
            $value = (string) $value;

            if (strpbrk($value, ",\"\r\n") !== false) {
                $value = '"' . str_replace('"', '""', $value) . '"';
            }

            $formatted[] = $value;
        }

        return implode(",", $formatted);
    }

    protected function formatHeader(array $columns): string
    {
        return $this->toCsv($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->toCsv(array_values($row));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}