<?php
declare(strict_types=1);

// Name: Opoku Evans
// Student ID: 22460082
// Question: 1

require_once 'StudentRecord.php';

try {

    // Create a student record
    $record = new StudentRecord("12345678", "Evans Opoku");

    echo "<h2>Student Academic Record</h2>";

    echo "Student ID: " . $record->studentId . "<br>";
    echo "Student Name: " . $record->getName() . "<br><br>";

    // Add valid scores
    echo "<h3>Adding Scores</h3>";

    echo "DCIT 201: ";
    var_dump($record->addScore("DCIT 201", 85));

    echo "<br>DCIT 202: ";
    var_dump($record->addScore("DCIT 202", 76));

    echo "<br>MATH 126: ";
    var_dump($record->addScore("MATH 126", 68));

    // Invalid score
    echo "<br><br>Score above 100: ";
    var_dump($record->addScore("DCIT 203", 110));

    // Duplicate course
    echo "<br>Duplicate course: ";
    var_dump($record->addScore("DCIT 201", 90));

    // Invalid course code
    echo "<br>Bad course code: ";
    var_dump($record->addScore("dcit201", 80));

    // Display average
    echo "<h3>Academic Summary</h3>";

    echo "Total Courses: " . $record->getCourseCount() . "<br>";

    echo "Average Score: " . $record->getAverage() . "<br>";

    // Display grades
    echo "<h3>Course Grades</h3>";

    echo "DCIT 201 Grade: " . $record->getGrade("DCIT 201") . "<br>";

    echo "DCIT 202 Grade: " . $record->getGrade("DCIT 202") . "<br>";

    echo "MATH 126 Grade: " . $record->getGrade("MATH 126") . "<br>";

    echo "DCIT 204 Grade: " . $record->getGrade("DCIT 204") . "<br>";

    // Test empty name
    echo "<h3>Testing Encapsulation</h3>";

    try {
        $record->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Empty name rejected: " . $e->getMessage() . "<br>";
    }

    // Test private scores
    try {
        var_dump($record->scores);
    } catch (Error $e) {
        echo "Private scores protected: " . $e->getMessage() . "<br>";
    }

    // Test readonly student ID
    try {
        $record->studentId = "87654321";
    } catch (Error $e) {
        echo "Readonly student ID protected: " . $e->getMessage() . "<br>";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}