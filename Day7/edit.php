<?php
include 'db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid notice ID.");
}

$stmt = $conn->prepare(
    "SELECT * FROM notices WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$notice = $result->fetch_assoc();
$stmt->close();

if (!$notice) {
    die("Notice not found.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    if ($title !== "" && $description !== "") {

        $stmt = $conn->prepare(
            "UPDATE notices SET title = ?, description = ? WHERE id = ?"
        );

        $stmt->bind_param("ssi", $title, $description, $id);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $message = "Error updating notice.";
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
    <title>Edit Notice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <h1>Edit Notice</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">

        <label>Notice Title</label>
        <input
            type="text"
            name="title"
            value="<?= htmlspecialchars($notice['title']) ?>"
            required
        >

        <label>Description</label>
        <textarea name="description" required><?= htmlspecialchars($notice['description']) ?></textarea>

        <button type="submit">Update Notice</button>
    </form>

    <a href="index.php">Back to Home</a>
</div>

</body>
</html>