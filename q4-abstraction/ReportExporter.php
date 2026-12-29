<?php


// Name: Obey Kian Billma
// Student ID: 22465364
// Question: 4 

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable {
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date) {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;
    abstract protected function formatFooter(int $count): string;

    final public function export(array $rows): string {
        if (empty($rows)) {
            return $this->formatFooter(0);
        }

        $output = $this->formatHeader(array_keys($rows[0]));

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}