<?php
declare(strict_types=1);

// Name: Opoku Evans
// Student ID: 22460082
// Question: 4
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

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total records: " . $count . PHP_EOL .
               $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return $this->formatHeader([]) .
                   $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);

        $output = $this->formatHeader($columns) . PHP_EOL;

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . PHP_EOL;
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }

    public function getTitle(): string
    {
        return $this->title;
    }
}