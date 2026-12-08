<!-- 60. Write a PHP program to create a login system using sessions and cookies. After
successful login, create a session and display a protected dashboard. Provide a logout
option to destroy the session. -->
<?php
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "12345") {
        $_SESSION['username'] = $username;

        setcookie("username", $username, time() + 3600, "/");

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<h2>Login Form</h2>

<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>

<?php
if (isset($error)) {
    echo $error;
}
?>
