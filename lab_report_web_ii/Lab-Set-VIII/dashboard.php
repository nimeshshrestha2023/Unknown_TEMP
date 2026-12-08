
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: problem60_login.php");
    exit();
}
?>

<h2>Welcome to Dashboard</h2>

<p>Username: <?php echo htmlspecialchars($_SESSION['username']); ?></p>

<a href="logout.php">Logout</a>
