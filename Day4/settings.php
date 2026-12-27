<?php
session_start();

if (isset($_POST['theme'])) {

    $theme = $_POST['theme'];

    if ($theme == "light" || $theme == "dark") {

        setcookie("theme", $theme, time() + (86400 * 30), "/");
    }

    header("Location: settings.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<h2>Theme Settings</h2>

<form method="POST">

    <label>Select Theme:</label>

    <select name="theme">
        <option value="light">Light Theme</option>
        <option value="dark">Dark Theme</option>
    </select>

    <button type="submit">Save Theme</button>

</form>

<?php include 'includes/footer.php'; ?>