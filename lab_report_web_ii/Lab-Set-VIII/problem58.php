<!-- 58. Write a PHP program to create, access, and destroy a cookie. Display appropriate
messages for each operation. -->
<?php
$message = "";

if (isset($_POST['create'])) {
    setcookie("username", "Ram Bahadur", time() + 3600, "/");
    $message = "Cookie created! Refresh the page to access it.";
}

if (isset($_POST['access'])) {
    if (isset($_COOKIE['username'])) {
        $message = "Cookie value: " . $_COOKIE['username'];
    } else {
        $message = "Cookie not found!";
    }
}

if (isset($_POST['destroy'])) {
    setcookie("username", "", time() - 3600, "/");
    $message = "Cookie destroyed! Refresh the page to update its status.";
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>PHP Cookie Operations</h2>

<form method="POST">
    <button name="create">Create Cookie</button>
    <button name="access">Access Cookie</button>
    <button name="destroy">Destroy Cookie</button>
</form>

<p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>
