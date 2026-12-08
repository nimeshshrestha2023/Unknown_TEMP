<?php
/*3. Write a PHP function that accepts an integer representing minutes and converts it into seconds.*/
// Function to convert minutes into seconds

function convertToSeconds($minutes) {

    $seconds = $minutes * 60;

    return $seconds;
}

// Accepting input from user
if (isset($_POST['submit'])) {
    $minutes = (int) $_POST['minutes'];
    // Calling the function
    $result = convertToSeconds($minutes);

    echo "Minutes: " . $minutes . "<br>";
    echo "Seconds: " . $result;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Minutes to Seconds</title>
</head>
<body>
    <h2>Convert Minutes into Seconds</h2>
    <form method="POST">
        Enter Minutes:
        <input type="number" name="minutes" required>
        <input type="submit" name="submit" value="Convert">
    </form>
</body>
</html>
