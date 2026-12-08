<!-- 50. Write a PHP program to create and validate a user registration form. Validate the
username, email address, date of birth, and phone number before storing the user's
information. -->
<?php
$message = "";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $dob = $_POST['dob'];
    $phone = trim($_POST['phone']);

    if (!preg_match("/^[a-zA-Z0-9_]{4,15}$/", $username)) {
        $message = "Invalid username! Use 4-15 letters, numbers or underscores.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address!";
    } elseif (
        !DateTime::createFromFormat('!Y-m-d', $dob) ||
        DateTime::createFromFormat('!Y-m-d', $dob)->format('Y-m-d') !== $dob ||
        $dob > date('Y-m-d')
    ) {
        $message = "Invalid date of birth!";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "Phone number must contain 10 digits!";
    } else {
        $message = "Registration successful!";
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>User Registration Form</h2>

    <form method="POST">
        Username:
        <input type="text" name="username" required><br><br>

        Email:
        <input type="email" name="email" required><br><br>

        Date of Birth:
        <input type="date" name="dob" required><br><br>

        Phone:
        <input type="text" name="phone" required><br><br>

        <button type="submit" name="register">Register</button>
    </form>

    <p><?php echo htmlspecialchars($message); ?></p>
</body>
</html>
