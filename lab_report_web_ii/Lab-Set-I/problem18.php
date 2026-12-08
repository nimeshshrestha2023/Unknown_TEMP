<!-- 18. Write a PHP program to create a new string by adding the last character of a given string
to both the beginning and end of the original string. -->
<!DOCTYPE html>
<html>
<head>
    <title>Add Last Character</title>
</head>
<body>
    <h2>Add Last Character to Both Ends</h2>
    <form method="POST">
        Enter a String:
        <input type="text" name="string" required>
        <button type="submit" name="submit">
            Generate String
        </button>

    </form>

    <?php

    // Function to add last character to both ends
    function addLastCharacter($string) {
        if ($string === "") {
            return $string;
        }
        $lastChar = substr($string, -1);
        return $lastChar . $string . $lastChar;
    }

    if (isset($_POST['submit'])) {
        $string = $_POST['string'];
        $result = addLastCharacter($string);
        echo "Result: " . htmlspecialchars($result);

    }
    ?>

</body>
</html>
