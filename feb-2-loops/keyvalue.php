<?php
// 1. Define the first student (Key-Value)
$student1 = [
    "Name"  => "Alex",
    "Age"   => 20,
    "Grade" => "A"
];

// 2. Define the second student (Key-Value)
$student2 = [
    "Name"  => "Jamie",
    "Age"   => 21,
    "Grade" => "B+"
];  

// 3. Create the 'students' array housing both student1 and student2
$students = [$student1, $student2];

// 4. Iterate through the main array
foreach ($students as $index => $studentDetails) {
    echo "<strong>Student #" . ($index + 1) . " Details:</strong><br>";
    
    // Nested loop to get Key-Value pairs for the current student
    foreach ($studentDetails as $key => $value) {
        echo "$key: $value <br>";
    }
    
    echo "<br>"; // Add a line break between students
}
?>