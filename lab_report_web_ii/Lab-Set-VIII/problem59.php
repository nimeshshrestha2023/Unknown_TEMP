<!-- 59. Write a PHP script to create and validate a login form containing username and
password fields. Display appropriate error messages for invalid credentials. -->
<?php
$message = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Sample login credentials
    $validUser = "admin";
    $validPass = "12345";

    if ($username == "" || $password == "") {
        $message = "Please enter username and password!";
    } elseif ($username == $validUser && $password == $validPass) {
        $message = "Login successful!";
    } else {
        $message = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>User Login Form</h2>

<form method="POST">
    Username:
    <input type="text" name="username" required><br><br>

    Password:
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Login</button>
</form>

<p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>
