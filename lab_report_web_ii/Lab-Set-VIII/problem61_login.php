
<?php
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "12345") {
        session_regenerate_id(true);
        $_SESSION['username'] = $username;
        $_SESSION['last_activity'] = time();

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<h2>Login Form</h2>

<?php
if (isset($_GET['timeout'])) {
    echo "Session expired! Please login again.";
}
if (isset($error)) {
    echo $error;
}
?>

<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>
