// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 4 - Abstraction

<?php

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

echo "===== STUDENT LAB REPORT EXPORT SYSTEM =====\n\n";

// Student score records
$rows = [

    [
        "Student ID" => "22343570",
        "Name" => "Richard Quaye",
        "Score" => 80
    ],

    [
        "Student ID" => "22492351",
        "Name" => "Elizabeth Frimpong",
        "Score" => 75
    ],

    [
        "Student ID" => "11497382",
        "Name" => "Terry Asare",
        "Score" => 95
    ]

];

// Set report title and date
$title = "Student Lab Scores";

$date = date('Y-m-d');

// Create exporter objects
$csv = new CsvExporter($title, $date);

$markdown = new MarkdownExporter($title, $date);


// ===== CSV EXPORT =====

echo "===== CSV REPORT =====\n\n";

echo $csv->export($rows);

echo "\n\n";

// ===== MARKDOWN EXPORT =====

echo "===== MARKDOWN REPORT =====\n\n";

echo $markdown->export($rows);

echo "\n\n";

// ===== SAVE REPORTS =====

echo "===== SAVING REPORTS =====\n\n";

try {

    $csvPath = saveReport(
        $csv,
        $rows,
        "student_scores"
    );

    echo "CSV report saved to: " . $csvPath . "\n";

    $markdownPath = saveReport(
        $markdown,
        $rows,
        "student_scores"
    );

    echo "Markdown report saved to: "
        . $markdownPath . "\n";
} catch (Throwable $e) {

    echo "Saving error: " . $e->getMessage() . "\n";
}


// ===== ABSTRACT CLASS TEST =====

echo "\n===== ABSTRACTION TEST =====\n";

try {

    $reflection = new ReflectionClass(ReportExporter::class);

    $report = $reflection->newInstance(
        "Student Lab Scores",
        $date
    );
} catch (Throwable $e) {

    echo "ReportExporter cannot be instantiated.\n";

    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n===== END OF REPORT EXPORT SYSTEM =====\n";
