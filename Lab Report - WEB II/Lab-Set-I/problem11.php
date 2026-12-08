<!-- 11. Write a PHP function that accepts the base, height, and shape (triangle or parallelogram) and
calculates the area of the specified shape. -->
<!DOCTYPE html>
<html>
<head>
    <title>Area Calculator</title>
</head>
<body>

    <h2>Calculate Area of Shapes</h2>
    <form method="POST">
        Enter Base:
        <input type="number" name="base" step="any" min="0" required>
        <br><br>
        Enter Height:
        <input type="number" name="height" step="any" min="0" required>
        <br><br>
        Select Shape:
        <select name="shape" required>
            <option value="triangle">Triangle</option>
            <option value="parallelogram">Parallelogram</option>
        </select>
        <br><br>
        <button type="submit" name="submit">
            Calculate Area
        </button>
    </form>

    <?php
    // Function to calculate area
    function calculateArea($base, $height, $shape) {

        if ($shape == "triangle") {
            return ($base * $height) / 2;
        }
        else if ($shape == "parallelogram") {
            return $base * $height;
        }
        else {
            return false;
        }
    }

    if (isset($_POST['submit'])) {
        $base = (float) $_POST['base'];
        $height = (float) $_POST['height'];
        $shape = $_POST['shape'];

        $area = calculateArea($base, $height, $shape);

        echo "<h3>Shape: " . ucfirst($shape) . "</h3>";
        echo "Area: " . $area;

    }

    ?>

</body>
</html>
