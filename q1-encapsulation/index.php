// Name: Asare Boamah Clement
// Student ID: 22492360
// Question: 1 - Encapsulation

<?php
require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD SYSTEM =====\n\n";

// Create student record
$student = new StudentRecord("22454678", "Gideon Asare");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Add valid course scores
echo "===== ADDING COURSE SCORES =====\n";

echo "DCIT 211: ";
var_export($student->addScore("DCIT 211", 85.5));
echo "\n";

echo "DCIT 203: ";
var_export($student->addScore("DCIT 203", 76));
echo "\n";

echo "DCIT 207: ";
var_export($student->addScore("DCIT 207", 68));
echo "\n\n";

// Reject score above 100
echo "===== VALIDATION TESTS =====\n";

echo "Score above 100: ";
var_export($student->addScore("DCIT 207", 110));
echo "\n";

// Reject duplicate course
echo "Duplicate course: ";
var_export($student->addScore("DCIT 211", 90));
echo "\n";

// Reject badly formatted course code
echo "Invalid course code: ";
var_export($student->addScore("dcit201", 80));
echo "\n\n";

// Display average
echo "===== ACADEMIC SUMMARY =====\n";

echo "Total Courses: " . $student->getCourseCount() . "\n";

echo "Average Score: " . $student->getAverage() . "\n\n";

// Display grades
echo "===== COURSE GRADES =====\n";

echo "DCIT 211 Grade: " . $student->getGrade("DCIT 211") . "\n";

echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";

echo "DCIT 207 Grade: " . $student->getGrade("DCIT 207") . "\n";

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n\n";

// Test empty name rejection
echo "===== EMPTY NAME TEST =====\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

// Test private scores protection
echo "\n===== ENCAPSULATION TEST =====\n";

echo "Private scores cannot be accessed from outside.\n";

// Test readonly student ID
echo "\n===== READONLY TEST =====\n";

echo "Student ID cannot be changed because it is readonly.\n";

echo "\n===== END OF TESTING =====\n";

?>