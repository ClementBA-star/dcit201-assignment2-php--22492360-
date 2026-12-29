// Name : Asare Boamah Clement
// Student ID: 22492360
// Question 4 - Abstraction
<?php

require_once 'Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    // Validate file name
    if (!preg_match('/^[A-Za-z0-9_-]+$/', $basename)) {
        throw new InvalidArgumentException(
            "Invalid file name."
        );
    }

    // Create output directory
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        if (
            !mkdir($outputDirectory, 0777, true)
            && !is_dir($outputDirectory)
        ) {
            throw new RuntimeException(
                "Could not create output folder."
            );
        }
    }

    // Get file extension
    $extension = $e->getFileExtension();

    // Build file path
    $fileName = $basename . "." . $extension;

    $filePath = $outputDirectory . "/" . $fileName;

    // Generate report
    $content = $e->export($rows);

    // Save report
    $result = file_put_contents($filePath, $content);

    if ($result === false) {
        throw new RuntimeException(
            "Could not save report."
        );
    }

    return "output/" . $fileName;
}
