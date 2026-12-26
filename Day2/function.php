<!--PHP basics: variables, arrays and control flow
Write small scripts for variables, strings, 
indexed and associative arrays, if/else, switch, loops and functions. 
Build a marks-to-grade calculator.
-->
<?php
// Create a function to welcome a student
function welcomeStudent($name) {
    return "Welcome " . $name . " to PHP Internship!";
}

// Call the function
echo welcomeStudent("Darshan");
?>