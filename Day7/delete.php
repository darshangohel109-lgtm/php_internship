<?php
include 'db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid notice ID.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stmt = $conn->prepare(
        "DELETE FROM notices WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error deleting notice.";
    }

    $stmt->close();
    $conn->close();
    exit();
}

$stmt = $conn->prepare(
    "SELECT title FROM notices WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$notice = $result->fetch_assoc();

$stmt->close();

if (!$notice) {
    die("Notice not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Notice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <h1>Delete Notice</h1>

    <p>
        Are you sure you want to delete:
        <strong><?= htmlspecialchars($notice['title']) ?></strong>?
    </p>

    <form method="POST">
        <button type="submit">Yes, Delete</button>
    </form>

    <a href="index.php">Cancel</a>
</div>

</body>
</html>