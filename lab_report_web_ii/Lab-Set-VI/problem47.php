<!-- 47. Design an HTML registration form and develop a PHP program to process and validate
the submitted data using server-side validation. The form should contain:
• Name
• Address
• Username
• Email
• Password
• Website
• Phone
• Gender
• Course
Apply appropriate validation rules for each field, including regular expressions where
necessary. Display suitable error messages for invalid input and a success message when all
data is valid. -->
<?php
$errors = [];
$success = "";

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $website = trim($_POST['website']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'] ?? "";
    $course = $_POST['course'] ?? "";

    // Name validation
    if (!preg_match("/^[a-zA-Z ]+$/", $name))
        $errors[] = "Invalid name.";

    // Address validation
    if (empty($address))
        $errors[] = "Address is required.";

    // Username validation
    if (!preg_match("/^[a-zA-Z0-9_]{4,15}$/", $username))
        $errors[] = "Username must be 4-15 characters.";

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = "Invalid email address.";

    // Password validation
    if (strlen($password) < 8)
        $errors[] = "Password must contain at least 8 characters.";

    // Website validation
    if (!filter_var($website, FILTER_VALIDATE_URL))
        $errors[] = "Invalid website URL.";

    // Phone validation
    if (!preg_match("/^[0-9]{10}$/", $phone))
        $errors[] = "Phone must contain 10 digits.";

    // Gender validation
    if (!in_array($gender, ["Male", "Female", "Other"]))
        $errors[] = "Please select a valid gender.";

    // Course validation
    if (!in_array($course, ["BIM", "BCA", "BBS"]))
        $errors[] = "Please select a valid course.";

    if (empty($errors))
        $success = "Registration successful!";
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Student Registration Form</h2>

<form method="POST">

    Name: <input type="text" name="name" required><br><br>

    Address: <input type="text" name="address" required><br><br>

    Username: <input type="text" name="username" required><br><br>

    Email: <input type="email" name="email" required><br><br>

    Password: <input type="password" name="password" required><br><br>

    Website: <input type="url" name="website" required><br><br>

    Phone: <input type="text" name="phone" required><br><br>

    Gender:
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <input type="radio" name="gender" value="Other"> Other
    <br><br>

    Course:
    <select name="course" required>
        <option value="">Select Course</option>
        <option value="BIM">BIM</option>
        <option value="BCA">BCA</option>
        <option value="BBS">BBS</option>
    </select>
    <br><br>

    <input type="submit" name="submit" value="Register">

</form>

<?php
foreach ($errors as $error) {
    echo "<p style='color:red'>" .
         htmlspecialchars($error) . "</p>";
}

if ($success != "") {
    echo "<h3 style='color:green'>$success</h3>";
}
?>

</body>
</html>
