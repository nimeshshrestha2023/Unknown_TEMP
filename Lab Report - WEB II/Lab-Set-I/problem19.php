<!-- 19. Write a PHP program to create a new string by adding the first three characters of a
given string to both the beginning and end of the original string. If the string contains
fewer than three characters, use all available characters. -->
<!DOCTYPE html>
<html>
<head>
    <title>Add First Three Characters</title>
</head>
<body>
    <h2>Add First Three Characters to Both Ends</h2>
    <form method="POST">
        Enter a String:
        <input type="text" name="string" required>
        <button type="submit" name="submit">
            Generate String
        </button>
    </form>

    <?php
    // Function to add first three characters
    function addFirstThree($string) {
        $firstThree = substr($string, 0, 3);
        return $firstThree . $string . $firstThree;
    }

    if (isset($_POST['submit'])) {
        $string = $_POST['string'];
        $result = addFirstThree($string);
        echo "Result: ". htmlspecialchars($result);
    }

    ?>

</body>
</html>
