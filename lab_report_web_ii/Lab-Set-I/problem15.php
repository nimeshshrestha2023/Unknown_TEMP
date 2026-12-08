<!-- 15. Write a PHP program to calculate the sum of two given integers. If both integers are
equal, return three times their sum. -->
<!DOCTYPE html>
<html>
<head>
    <title>Calculate Sum</title>
</head>
<body>
    <h2>Sum of Two Integers</h2>
    <form method="POST">
        Enter First Number:
        <input type="number" name="num1" step="1" required>
        <br><br>
        Enter Second Number:
        <input type="number" name="num2" step="1" required>
        <br><br>
        <button type="submit" name="submit">
            Calculate Sum
        </button>

    </form>

    <?php
    // Function to calculate sum
    function calculateSum($num1, $num2) {
        if ($num1 == $num2) {
            return 3 * ($num1 + $num2);
        }
        else {
            return $num1 + $num2;
        }
    }

    if (isset($_POST['submit'])) {
        $num1 = (int) $_POST['num1'];
        $num2 = (int) $_POST['num2'];
        $result = calculateSum($num1, $num2);
        echo "<h3>First Number: $num1</h3>";
        echo "<h3>Second Number: $num2</h3>";
        echo "Result: " . $result;
    }
    ?>

</body>
</html>
