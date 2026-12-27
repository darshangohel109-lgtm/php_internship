<?php
require_once "config/database.php";

try {
    $sql = "SELECT * FROM notices";
    $stmt = $pdo->query($sql);
    $notices = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error fetching notices: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Notice Board</title>
</head>
<body>

    <h1>Notice Board</h1>
    <?php if (!empty($notices)): ?>

    <?php foreach ($notices as $notice): ?>

        <div class="notice">

            <?php foreach ($notice as $column => $value): ?>

                <p>
                    <strong>
                        <?= htmlspecialchars($column) ?>:
                    </strong>

                    <?= htmlspecialchars((string)$value) ?>
                </p>

            <?php endforeach; ?>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>No notices found.</p>

<?php endif; ?>
</body>
</html>