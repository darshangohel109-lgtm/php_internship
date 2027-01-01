<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    if ($title !== "" && $description !== "") {

        $stmt = $conn->prepare(
            "INSERT INTO notices (title, description) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $title, $description);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $message = "Error creating notice.";
        }

        $stmt->close();

    } else {
        $message = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Notice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <h1>Create New Notice</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">
        <label>Notice Title</label>
        <input type="text" name="title" required>

        <label>Description</label>
        <textarea name="description" required></textarea>

        <button type="submit">Create Notice</button>
    </form>

    <a href="index.php">Back to Home</a>
</div>

</body>
</html>