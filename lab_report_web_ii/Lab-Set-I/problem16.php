<!-- 16. Write a PHP program to add "if" to the beginning of a string. If the string already begins
with "if", return the original string unchanged. -->
<!DOCTYPE html>
<html>
<head>
    <title>Add If to String</title>
</head>
<body>
    <form method="POST">
        Enter a String:
        <input type="text" name="string" required>
        <button type="submit" name="submit">
            Check String
        </button>
    </form>

    <?php

    // Function to add "if" to a string
    function addIf($string) {

        if (str_starts_with($string, "if")) {
            return $string;
        }
        else {
            return "if" . $string;
        }
    }

    if (isset($_POST['submit'])) {
        $string = $_POST['string'];
        $result = addIf($string);

        echo "<h3>Original String: ". htmlspecialchars($string) . "</h3>";

        echo "Result: ". htmlspecialchars($result);

    }
    ?>
</body>
</html>
