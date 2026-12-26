<!--PHP basics: variables, arrays and control flow
Write small scripts for variables, strings, 
indexed and associative arrays, if/else, switch, loops and functions. 
Build a marks-to-grade calculator.
-->
<?php
// Set student attendance status
$status = "Present";

// Check attendance status
switch ($status) {
    case "Present":
        echo "Student is present.";
        break;

    case "Absent":
        echo "Student is absent.";
        break;

    default:
        echo "Invalid status.";
}
?>
