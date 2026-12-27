<?php
session_start();

if (isset($_POST['submit'])) {
    $_SESSION['username'] = $_POST['username'];
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<h2>Welcome Page</h2>

<form method="POST">
    <label>Enter Your Name:</label>

    <input type="text" name="username" required>

    <button type="submit" name="submit">
        Save Name
    </button>
</form>

<?php
if (isset($_SESSION['username'])) {
    echo "Welcome " . htmlspecialchars($_SESSION['username']);
}
?>

<?php include 'includes/footer.php'; ?>