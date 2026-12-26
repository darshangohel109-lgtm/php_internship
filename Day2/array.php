<!--PHP basics: variables, arrays and control flow
Write small scripts for variables, strings, 
indexed and associative arrays, if/else, switch, loops and functions. 
Build a marks-to-grade calculator.
-->
<?php
// Indexed array of subjects
$subjects = ["PHP", "Python", "Java", "HTML"];

echo "My Subjects:<br>";

foreach ($subjects as $subject) {
    echo $subject . "<br>";
}

// Associative array of marks
$marks = [
    "PHP" => 85,
    "Python" => 90,
    "Java" => 80
];

echo "<br>Subject Marks:<br>";

foreach ($marks as $subject => $mark) {
    echo $subject . ": " . $mark . "<br>";
}
?>