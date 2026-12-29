<?php
/*
Name: Obey Kian Billma
Student ID: 22465364
question : 1
*/

require_once 'StudentRecord.php';
$student = new StudentRecord("52032132", "Ama Mensah");

echo "Student ID: " . $student->studentId . PHP_EOL;
echo "Student Name: " . $student->getName() . PHP_EOL;

echo PHP_EOL . "--- Adding Scores ---" . PHP_EOL;

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("MATH 223", 78));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("DCIT 203", 105));
var_dump($student->addScore("BAD 201", 70));

echo PHP_EOL . "--- Student Results ---" . PHP_EOL;

echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . PHP_EOL;
echo "Course Count: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;
echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "Missing Course Grade: " . $student->getGrade("MATH 225") . PHP_EOL;

echo PHP_EOL . "--- Testing Errors ---" . PHP_EOL;

try {
    $student->setName("");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected successfully." . PHP_EOL;
}

try {
    $student->scores;
} catch (Error $e) {
    echo "Private scores cannot be accessed." . PHP_EOL;
}

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Student ID cannot be changed." . PHP_EOL;
}
