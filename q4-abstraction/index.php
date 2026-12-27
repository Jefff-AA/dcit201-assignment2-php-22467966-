<?php
declare(strict_types=1);

// Name: Jephthah Akunnor Annor
// Student ID: 22467966
// Question 4: Abstraction

require_once 'ReportExporter.php';

echo "===== STUDENT SCORE REPORTS =====\n\n";

// Student records
$students = [
    [
        "Student ID" => "22467966",
        "Name" => "Jephthah AkunnorAnnor",
        "Score" => 95
    ],
    [
        "Student ID" => "22467967",
        "Name" => "Kinsley Mawuli",
        "Score" => 85
    ],
    [
        "Student ID" => "22467968",
        "Name" => "Ronald Calvin",
        "Score" => 79
    ]
];


$csv = new CsvExporter(
    "Student Scores Report",
    "2026-12-26"
);


$markdown = new MarkdownExporter(
    "Student Scores Report",
    "2026-12-26"
);


echo "===== CSV REPORT =====\n";

echo $csv->export($students) . "\n";

echo "\n===== MARKDOWN REPORT =====\n";

echo $markdown->export($students) . "\n";

// Save both reports
echo "\n===== SAVING REPORTS =====\n";

$csvPath = saveReport(
    $csv,
    $students,
    "student_scores"
);

$markdownPath = saveReport(
    $markdown,
    $students,
    "student_scores"
);

echo "CSV file saved: " . $csvPath . "\n";

echo "Markdown file saved: " . $markdownPath . "\n";

// Test abstract class
echo "\n===== ABSTRACT CLASS TEST =====\n";

try {
    $report = new ReportExporter(
        "Test Report",
        "2026-12-26"
    );
} catch (Error $e) {
    echo "Error: Cannot instantiate ReportExporter because it is abstract.\n";
}

echo "\n===== TEST COMPLETE =====\n";
