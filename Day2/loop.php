<!--PHP basics: variables, arrays and control flow
Write small scripts for variables, strings, 
indexed and associative arrays, if/else, switch, loops and functions. 
Build a marks-to-grade calculator.
-->
<?php
// Print numbers using for loop
for ($i = 1; $i <= 5; $i++) {
    echo $i . "<br>";
}

// Print numbers using while loop
$j = 1;

while ($j <= 5) {
    echo "Number: " . $j . "<br>";
    $j++;
}

// Display subjects using foreach
$subjects = ["PHP", "Java", "Python"];

foreach ($subjects as $subject) {
    echo $subject . "<br>";
}
?>