<?php
/*5. Write a PHP function that accepts the base and height of a triangle and returns its area.*/

// Function to calculate the area of a triangle
function calculateArea($base, $height) {
    $area = ($base * $height) / 2;
    return $area;
}

// Accepting input from user
if (isset($_POST['submit'])) {
    $base = $_POST['base'];
    $height = $_POST['height'];
    // Calling the function
    $result = calculateArea($base, $height);
    echo "Base: " . $base . "<br>";
    echo "Height: " . $height . "<br>";
    echo "Area of Triangle: " . $result;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Area of Triangle</title>
</head>
<body>

    <h2>Calculate Area of Triangle</h2>
    <form method="POST">
        Enter Base:
        <input type="number" name="base"
               step="any" min="0" required>
        <br><br>
        Enter Height:
        <input type="number" name="height"
               step="any" min="0" required>
        <br><br>
        <input type="submit" name="submit"
               value="Calculate Area">
    </form>
</body>
</html>
