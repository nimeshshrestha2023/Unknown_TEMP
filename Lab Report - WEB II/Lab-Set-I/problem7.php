<?php
/*Write a PHP program to calculate the total points obtained by a football team based on
wins, draws, and losses. The function should assign 3 points for a win, 1 point for a draw,
and 0 points for a loss. Accept the values through an HTML form and display the total
games played and total points. Validate the input to prevent negative values.*/

// Function to calculate football points
function calculatePoints($wins, $draws, $losses) {
    $totalGames = $wins + $draws + $losses;
    $totalPoints = ($wins * 3) + ($draws * 1);
    return [$totalGames, $totalPoints];
}

$error = "";
$result = null;

// Checking form submission
if (isset($_POST['submit'])) {
    $wins = $_POST['wins'];
    $draws = $_POST['draws'];
    $losses = $_POST['losses'];
    // Validating negative values
    if ($wins < 0 || $draws < 0 || $losses < 0) {

        $error = "Negative values are not allowed.";
    } else {

        // Calling the function
        $result = calculatePoints($wins, $draws, $losses);

        $totalGames = $result[0];
        $totalPoints = $result[1];
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Football Team Points</title>
</head>
<body>
    <h2>Football Team Points Calculator</h2>

    <form method="POST">
        Enter Wins:
        <input type="number" name="wins"
               min="0" step="1" required>
        <br><br>
        Enter Draws:
        <input type="number" name="draws"
               min="0" step="1" required>
        <br><br>
        Enter Losses:
        <input type="number" name="losses"
               min="0" step="1" required>
        <br><br>
        <input type="submit" name="submit"
               value="Calculate Points">

    </form>

    <?php
    if ($error != "") {
        echo "<p style='color:red;'>$error</p>";
    } elseif ($result !== null) {
        echo "<h3>Team Results</h3>";
        echo "Total Games Played: " . $totalGames . "<br>";
        echo "Total Points Obtained: " . $totalPoints;
    }
    ?>
</body>
</html>
