<?php
// Store my name
$firstName = "Darshan";
$lastName = "Gohel";

// Find string length
echo "Length: " . strlen($firstName) . "<br>";

// Convert to uppercase
echo "Uppercase: " . strtoupper($firstName) . "<br>";

// Convert to lowercase
echo "Lowercase: " . strtolower($firstName) . "<br>";

// Join two strings using dot
$fullName = $firstName . " " . $lastName;

echo "Full Name: " . $fullName;
?>