<?php
declare(strict_types=1);

// Name: Jephthah Akunnor Annor
// Student ID: 22467966
// Question 1: Encapsulation

require_once 'StudentRecord.php';

// Create a student record
$student = new StudentRecord("22467966", "Jephthah Akunnor Annor");

echo "===== STUDENT ACADEMIC RECORD =====\n";

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Add valid scores
echo "===== ADDING SCORES =====\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("MATH 223", 78.0));
var_dump($student->addScore("STAT 221", 92.0));

// Test invalid score
echo "\n===== TESTING INVALID SCORES =====\n";

echo "Score above 100: ";
var_dump($student->addScore("DCIT 203", 105.0));

// Test duplicate course
echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90.0));

// Test badly formatted course code
echo "Bad course code: ";
var_dump($student->addScore("dcit201", 80.0));

// Display average and course count
echo "\n===== ACADEMIC SUMMARY =====\n";

echo "Number of courses: " . $student->getCourseCount() . "\n";
echo "Average score: " . $student->getAverage() . "\n";

// Display grades
echo "\n===== STUDENT GRADES =====\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 223: " . $student->getGrade("MATH 223") . "\n";
echo "STAT 221: " . $student->getGrade("STAT 221") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";

// Test empty name
echo "\n===== TESTING EMPTY NAME =====\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test accessing private scores
echo "\n===== TESTING PRIVATE PROPERTY =====\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Error: Cannot access private scores.\n";
}

// Test changing readonly student ID
echo "\n===== TESTING READONLY PROPERTY =====\n";

try {
    $student->studentId = "66976422";
} catch (Error $e) {
    echo "Error: Cannot change readonly student ID.\n";
}

echo "\n===== TEST COMPLETE =====\n";
