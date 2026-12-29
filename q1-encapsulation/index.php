<?php
declare(strict_types=1);

// Name: Mends Blessing Ana
// Student ID: 22490103
// Question 1: Encapsulation - Test Program

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord("22490103", "  Nelly  ");

echo "=== STUDENT ACADEMIC RECORD ===\n";
echo "Student ID: {$student->studentId}\n";
echo "Name: {$student->getName()}\n";
echo "Initial average: {$student->getAverage()}\n";

echo "\nAdding valid scores:\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 203", 76));
var_dump($student->addScore("MATH 223", 92));

echo "\nTesting invalid scores:\n";

echo "Score above 100: ";
var_dump($student->addScore("DCIT 207", 110));

echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 95));

echo "Invalid course code: ";
var_dump($student->addScore("dcit211", 80));

echo "Negative score: ";
var_dump($student->addScore("DCIT 211", -10));

echo "\nAcademic results:\n";

echo "Course count: {$student->getCourseCount()}\n";
echo "DCIT 201 score: {$student->getScore('DCIT 201')}\n";
echo "Average: {$student->getAverage()}\n";

echo "DCIT 201 grade: {$student->getGrade('DCIT 201')}\n";
echo "DCIT 203 grade: {$student->getGrade('DCIT 203')}\n";
echo "MATH 223 grade: {$student->getGrade('MATH 223')}\n";
echo "DCIT 211 grade: {$student->getGrade('DCIT 211')}\n";

echo "\nTesting encapsulation:\n";

$student->setName("  Brooke Davis  ");
echo "Updated name: {$student->getName()}\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: {$e->getMessage()}\n";
}

try {
    print_r($student->scores);
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}

try {
    $invalidStudent = new StudentRecord("1234", "Nathan Scott");
} catch (InvalidArgumentException $e) {
    echo "Error: {$e->getMessage()}\n";
}