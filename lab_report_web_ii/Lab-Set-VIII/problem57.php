<!-- 57. Write a PHP program to create a cookie containing a user's name and display the stored
cookie value on another page. -->
<?php
if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);

    if ($name != "") {
        setcookie("username", $name, time() + 3600, "/");
        header("Location: display_cookie.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Enter Your Name</h2>

    <form method="POST">
        <input type="text" name="name" required>
        <button type="submit" name="submit">Save Cookie</button>
    </form>
</body>
</html>
