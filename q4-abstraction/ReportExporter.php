<?php
declare(strict_types=1);

// Name: Jephthah Akunnor Annor
// Student ID: 22467966
// Question 4: Abstraction

// Interface
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

// Trait
trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}

// Abstract class
abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "\nNumber of records: " . $count
            . "\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = !empty($rows) ? array_keys($rows[0]) : [];

        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= "\n" . $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}

// CSV Exporter
class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_values($row));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

// Markdown Exporter
class MarkdownExporter extends ReportExporter
{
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

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

// Save report function
function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputFolder = __DIR__ . "/output";

    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    $filePath = $outputFolder . "/" . $basename
        . "." . $e->getFileExtension();

    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}
