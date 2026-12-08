<!-- 10. Write a recursive PHP function that accepts a string and returns its length. -->
<!DOCTYPE html>
<html>
<head>
    <title>String Length Using Recursion</title>
</head>
<body>
    <h2>Find String Length</h2>
    <form method="POST">
        Enter a string:
        <input type="text" name="string" required>
        <button type="submit" name="submit">Calculate</button>
    </form>

    <?php
    // Recursive function to calculate string length
    function stringLength($str) {

        // Base condition
        if ($str === "") {
            return 0;
        }

        // Recursive call
        return 1 + stringLength(substr($str, 1));
    }

    if (isset($_POST['submit'])) {
        $string = $_POST['string'];
        $length = stringLength($string);
        echo "<h3>String: " . htmlspecialchars($string) . "</h3>";
        echo "Length of string: " . $length;
    }

    ?>

</body>
</html>
