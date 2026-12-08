
<?php
session_start();

$timeout = 300; // 5 minutes

if (!isset($_SESSION['username'])) {
    header("Location: problem61_login.php");
    exit();
}

if (time() - $_SESSION['last_activity'] > $timeout) {
    session_unset();
    session_destroy();

    header("Location: problem61_login.php?timeout=1");
    exit();
}

$_SESSION['last_activity'] = time();
?>

<h2>Welcome to Dashboard</h2>

<p>Username: <?php echo htmlspecialchars($_SESSION['username']); ?></p>

<p>Your session is active.</p>

<a href="logout.php">Logout</a>
