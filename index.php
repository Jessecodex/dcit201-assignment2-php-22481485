<?php
// Name: Gyimah Jesse Kofi
// Student ID: 22481485
// Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord("22481485", "  Gyimah Jesse Kofi  ");
echo "Record: {$student->studentId}, {$student->getName()}\n";

var_dump($student->addScore("DCIT 201", 82));
var_dump($student->addScore("MATH 121", 67.5));
var_dump($student->addScore("UGRC 110", 58));
echo "Score above 100: ";
var_dump($student->addScore("DCIT 203", 105));
echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90));
echo "Bad course code: ";
var_dump($student->addScore("dcit201", 70));

echo "Courses: {$student->getCourseCount()}\n";
echo "Average: {$student->getAverage()}\n";
foreach (["DCIT 201", "MATH 121", "UGRC 110", "DCIT 999"] as $code) {
    echo "$code grade: {$student->getGrade($code)}\n";
}

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    print_r($student->scores);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    $student->studentId = "11111111";
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    new StudentRecord("123", "Test");
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
