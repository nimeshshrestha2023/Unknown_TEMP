<?php
/*Write a PHP program to calculate the area of a circle by accepting the radius as input and
defining the value of PI as a constant.*/

// Defining PI as a constant
define("PI", 3.14159);
$area = "";

if (isset($_POST['calculate'])) {
    // Accepting radius from user
    $radius = $_POST['radius'];
    // Calculating area of circle
    $area = PI * $radius * $radius;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Area of Circle</title>
</head>
<body>
    <h2>Calculate Area of Circle</h2>
    <form method="POST">
        Enter Radius:
        <input type="number" name="radius"
               step="any" min="0" required>
        <input type="submit" name="calculate"
               value="Calculate">
    </form>
    <?php
    if (isset($_POST['calculate'])) {
        echo "<h3>Result:</h3>";
        echo "Radius: " . $radius . "<br>";
        echo "Value of PI: " . PI . "<br>";
        echo "Area of Circle: " . $area;
    }
    ?>
</body>
</html>
