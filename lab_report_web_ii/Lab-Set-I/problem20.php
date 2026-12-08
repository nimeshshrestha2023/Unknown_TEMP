<!-- 20. Write a PHP program to accept three integers and determine the largest number. -->
<!DOCTYPE html>
<html>
<head>
    <title>Largest Among Three Numbers</title>
</head>
<body>
    <h2>Find the Largest Number</h2>
    <form method="POST">
        Enter First Number:
        <input type="number" name="num1" step="1" required>
        <br><br>
        Enter Second Number:
        <input type="number" name="num2" step="1" required>
        <br><br>
        Enter Third Number:
        <input type="number" name="num3" step="1" required>
        <br><br>
        <button type="submit" name="submit">
            Find Largest
        </button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $num1 = (int) $_POST['num1'];
        $num2 = (int) $_POST['num2'];
        $num3 = (int) $_POST['num3'];
        if ($num1 >= $num2 && $num1 >= $num3) {
            $largest = $num1;
        }
        else if ($num2 >= $num1 && $num2 >= $num3) {
            $largest = $num2;
        }
        else {
            $largest = $num3;
        }
        echo "<h3>First Number: $num1</h3>";
        echo "<h3>Second Number: $num2</h3>";
        echo "<h3>Third Number: $num3</h3>";
        echo "<h2>Largest Number: $largest</h2>";

    }

    ?>

</body>
</html>
