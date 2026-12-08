<?php
/*6. Write a PHP function that accepts a person's age in years and calculates the approximate age in days.*/

// Function to calculate age in days
function calculateAgeInDays($age) {
    $days = $age * 365;
    return $days;
}

// Accepting age from user
if (isset($_POST['submit'])) {
    $age = (int) $_POST['age'];
    // Calling the function
    $result = calculateAgeInDays($age);
    echo "Age in Years: " . $age . "<br>";
    echo "Approximate Age in Days: " . $result;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Age in Days</title>
</head>
<body>
    <h2>Calculate Age in Days</h2>
    <form method="POST">
        Enter Your Age:
        <input type="number" name="age" required>
        <br><br>
        <input type="submit" name="submit" value="Calculate">
    </form>
</body>
</html>
