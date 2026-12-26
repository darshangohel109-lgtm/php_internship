
<?php
// Create empty variables for errors
$nameError = "";
$emailError = "";
$phoneError = "";

// Store submitted values
$name = "";
$email = "";
$phone = "";

// Check form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["student_name"] ?? "");
    $email = trim($_POST["student_email"] ?? "");
    $phone = trim($_POST["mobile_number"] ?? "");

    // Check student name
    if (empty($name)) {
        $nameError = "Please enter your name.";
    }

    // Check email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Please enter a valid email address.";
    }

    // Check phone number
    if (!ctype_digit($phone) || strlen($phone) != 10) {
        $phoneError = "Enter a valid 10-digit phone number.";
    }

    // Display success message
    if ($nameError == "" && $emailError == "" && $phoneError == "") {
        echo "Registration completed successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body {
            font-family: Arial;
            margin: 30px;
        }

        input {
            padding: 8px;
            margin: 5px 0;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

<h2>Student Registration Form</h2>

<form method="POST" action="">

    <label>Student Name:</label><br>
    <input type="text" name="student_name"
    value="<?php echo htmlspecialchars($name); ?>">
    <span class="error"><?php echo htmlspecialchars($nameError); ?></span>
    <br><br>

    <label>Email Address:</label><br>
    <input type="text" name="student_email"
    value="<?php echo htmlspecialchars($email); ?>">
    <span class="error"><?php echo htmlspecialchars($emailError); ?></span>
    <br><br>

    <label>Mobile Number:</label><br>
    <input type="text" name="mobile_number"
    value="<?php echo htmlspecialchars($phone); ?>">
    <span class="error"><?php echo htmlspecialchars($phoneError); ?></span>
    <br><br>

    <button type="submit">Register</button>

</form>

</body>
</html>
