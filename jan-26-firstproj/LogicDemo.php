<?php

// 1. Grading Logic
$score = 86;
if ($score >= 90) {
    echo "Grade: A <br>";
} elseif ($score >= 80) {
    echo "Grade: B <br>";
} else {
    echo "Grade: C <br>";
}

// 2. Strict === vs Loose == Comparison
$user = "42";
if ($user === 42) {
    echo "Strict match: User is the number 42. <br>";
} elseif ($user == 42) {
    echo "Loose match: User is equal to 42. <br>";
} else {
    echo "No match. <br>";
}

// 3. Logical Operators
$isMember = true;
$total = 120;
if ($isMember && $total > 100) {
    echo "Discount Applied! <br>";
}

?>