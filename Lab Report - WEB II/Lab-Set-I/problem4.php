<?php
/*4. Write a PHP function that accepts two numbers as arguments and returns their sum.*/

// Function to calculate the sum of two numbers
function calculateSum($num1, $num2) {
    $sum = $num1 + $num2;
    return $sum;
}

// Accepting two numbers from user
if (isset($_POST['submit'])) {
    $a = $_POST['num1'];
    $b = $_POST['num2'];
    // Calling the function
    $result = calculateSum($a, $b);
    echo "First Number: " . $a . "<br>";
    echo "Second Number: " . $b . "<br>";
    echo "Sum: " . $result;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Two Numbers</title>
</head>
<body>
    <h2>Addition of Two Numbers</h2>
    <form method="POST">
        Enter First Number:
        <input type="number" name="num1" required>
        <br><br>
        Enter Second Number:
        <input type="number" name="num2"
               step="any" required>
        <br><br>
        <input type="submit" name="submit" value="Calculate Sum">

    </form>
</body>
</html>
