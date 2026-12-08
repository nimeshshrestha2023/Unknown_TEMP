<!-- 17. Write a PHP program to create a new string by repeating the first two characters of a
given string four times. If the string contains fewer than two characters, return the
original string. -->
<!DOCTYPE html>
<html>
<head>
    <title>Repeat First Two Characters</title>
</head>
<body>
    <h2>Repeat First Two Characters Four Times</h2>

    <form method="POST">
        Enter a String:
        <input type="text" name="string" required>
        <button type="submit" name="submit">
            Generate String
        </button>

    </form>

    <?php

    // Function to repeat first two characters
    function repeatCharacters($string) {
        if (strlen($string) < 2) {
            return $string;
        }
        else {
            $firstTwo = substr($string, 0, 2);

            return str_repeat($firstTwo, 4);
        }
    }

    if (isset($_POST['submit'])) {
        $string = $_POST['string'];
        $result = repeatCharacters($string);
        echo "Result: ". htmlspecialchars($result);
    }

    ?>

</body>
</html>
