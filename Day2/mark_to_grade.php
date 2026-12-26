<!--PHP basics: variables, arrays and control flow
Write small scripts for variables, strings, 
indexed and associative arrays, if/else, switch, loops and functions. 
Build a marks-to-grade calculator.
-->
<?php
// Function to calculate grade using marks
function calculateGrade($marks) {

    if ($marks >= 90) {
        return "A Grade";
    }
    elseif ($marks >= 75) {
        return "B Grade";
    }
    elseif ($marks >= 50) {
        return "C Grade";
    }
    elseif ($marks >= 35) {
        return "D Grade";
    }
    else {
        return "Fail";
    }
}

// Test function with different marks
echo "Marks: 95 - " . calculateGrade(95) . "<br>";
echo "Marks: 80 - " . calculateGrade(80) . "<br>";
echo "Marks: 60 - " . calculateGrade(60) . "<br>";
echo "Marks: 40 - " . calculateGrade(40) . "<br>";
echo "Marks: 25 - " . calculateGrade(25);
?>