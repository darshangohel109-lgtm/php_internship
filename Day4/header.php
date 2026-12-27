<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$theme = $_COOKIE['theme'] ?? 'light';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sessions and Cookies</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="<?php echo htmlspecialchars($theme); ?>">

<header>
    <h1>My PHP Website</h1>
</header>