<!-- 21. Write a PHP program to convert the last three characters of a given string to uppercase.
If the string contains fewer than three characters, convert the entire string to uppercase. -->
<!DOCTYPE html>
<html>
<head>
    <title>Convert Last Three Characters</title>
</head>
<body>
    <h2>Convert Last Three Characters to Uppercase</h2>
    <form method="POST">
        Enter a String:
        <input type="text" name="string" required>
        <button type="submit" name="submit">
            Convert
        </button>
    </form>

    <?php
    // Function to convert last three characters
    function convertLastThree($string) {
        $length = strlen($string);
        if ($length < 3) {
            return strtoupper($string);
        }
        else {
            $firstPart = substr($string, 0, $length - 3);
            $lastThree = strtoupper(substr($string, -3));
            return $firstPart . $lastThree;
        }
    }

    if (isset($_POST['submit'])) {
        $string = $_POST['string'];
        $result = convertLastThree($string);
        echo "Result: ". htmlspecialchars($result);
    }

    ?>

</body>
</html>
