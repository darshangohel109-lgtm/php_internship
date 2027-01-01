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

if (!$notice) {
    die("Notice not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Notice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <h1>Notice Details</h1>

    <h3>Title</h3>
    <p><?= htmlspecialchars($notice['title']) ?></p>

    <h3>Description</h3>
    <p><?= nl2br(htmlspecialchars($notice['description'])) ?></p>

    <h3>Created At</h3>
    <p><?= htmlspecialchars($notice['created_at']) ?></p>

    <a href="edit.php?id=<?= $notice['id'] ?>" class="btn">
        Edit Notice
    </a>

    <a href="index.php" class="btn">Back</a>
</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>