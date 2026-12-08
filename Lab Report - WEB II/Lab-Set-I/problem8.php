<?php
/*8. Write a PHP function that accepts two strings and returns true if both strings contain the
same number of characters; otherwise, return false.*/

// Function to compare string lengths
function checkStringLength($str1, $str2) {

    if (strlen($str1) == strlen($str2)) {
        return true;
    } else {
        return false;
    }
}

// Accepting two strings from user
if (isset($_POST['submit'])) {

    $string1 = $_POST['string1'];
    $string2 = $_POST['string2'];

    // Calling the function
    $result = checkStringLength($string1, $string2);

    echo "First String: " . htmlspecialchars($string1) . "<br>";
    echo "Second String: " . htmlspecialchars($string2) . "<br>";

    if ($result == true) {
        echo "Both strings have the same number of characters.";
    } else {
        echo "Both strings have different numbers of characters.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Compare String Length</title>
</head>
<body>

    <h2>Compare String Length</h2>
    <form method="POST">
        Enter First String:
        <input type="text" name="string1" required>
        <br><br>
        Enter Second String:
        <input type="text" name="string2" required>
        <br><br>

        <input type="submit" name="submit"
               value="Compare">

    </form>

</body>
</html>
