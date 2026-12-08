<!-- 9. Write a PHP function that accepts an integer and returns true if the number is evenly
divisible by 5 and false otherwise. -->
<!DOCTYPE html>
<html>
<head>
    <title>Divisibility Check</title>
</head>
<body>
    <h2>Check Divisibility by 5</h2>
    <form method="POST">
        Enter an integer:
        <input type="number" name="number" step="1" required>
        <button type="submit" name="submit">Check</button>
    </form>
    <?php

    function isDivisibleByFive($number) {
        if ($number % 5 == 0) {
            return true;
        } else {
            return false;
        }
    }

    if (isset($_POST['submit'])) {
        $number = (int) $_POST['number'];
        if (isDivisibleByFive($number)) {
            echo "<h3>$number is divisible by 5.</h3>";
            echo "Result: true";
        } else {
            echo "<h3>$number is not divisible by 5.</h3>";
            echo "Result: false";
        }
    }
    ?>
</body>
</html>
