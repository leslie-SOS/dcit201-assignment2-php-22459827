<?php

// Agyekum Leslie  Student ID: 22459827  Question 1

declare(strict_types=1);

require_once 'StudentRecord.php';

echo "Question 1: StudentRecord Encapsulation Test ";

$record = new StudentRecord("22459827", "  Agyekum Leslie  ");
echo "Created Record: {$record->getName()} (ID: {$record->studentId})";


echo "Add DCIT 201 (84.5): " . ($record->addScore("DCIT 201", 84.5) ? "true" : "false") . "\n";
echo "Add DCIT 203 (76.0): " . ($record->addScore("DCIT 203", 76.0) ? "true" : "false") . "\n";
echo "Add STAT 221 (68.0): " . ($record->addScore("STAT 221", 68.0) ? "true" : "false") . "\n";
echo "Add MATH 223 (52.0): " . ($record->addScore("MATH 223", 52.0) ? "true" : "false") . "\n\n";

echo "Add DCIT 205 with score 105 (invalid > 100): " . ($record->addScore("DCIT 205", 105.0) ? "true" : "false") . "\n";
echo "Add DCIT 201 again (duplicate course): " . ($record->addScore("DCIT 201", 90.0) ? "true" : "false") . "\n";
echo "Add dcit201 (badly formatted code): " . ($record->addScore("dcit201", 80.0) ? "true" : "false") . "\n\n";

echo "Course Count: " . $record->getCourseCount() . "\n";
echo "Average Score: " . $record->getAverage() . "\n";
echo "Grade for DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "Grade for DCIT 203: " . $record->getGrade("DCIT 203") . "\n";
echo "Grade for MATH 223: " . $record->getGrade("MATH 223") . "\n";
echo "Grade for DCIT 299 (not added): " . $record->getGrade("DCIT 299") . "\n\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught empty name: " . $e->getMessage() . "\n";
}

try {
    print_r($record->scores);
} catch (Throwable $e) {
    echo "Caught private \$scores access: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = "99999999";
} catch (Throwable $e) {
    echo "Caught readonly \$studentId modification: " . $e->getMessage() . "\n";
}
