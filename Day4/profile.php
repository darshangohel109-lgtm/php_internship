<?php
session_start();
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<h2>User Profile</h2>

<?php
if (isset($_SESSION['username'])) {
    echo "Your Name: " .
    htmlspecialchars($_SESSION['username']);
} else {
    echo "No user found. Please enter your name first.";
}
?>

<br><br>

<a href="logout.php">Logout</a>

<?php include 'includes/footer.php'; ?>