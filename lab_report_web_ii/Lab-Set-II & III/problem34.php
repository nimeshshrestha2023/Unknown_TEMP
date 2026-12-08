<!-- 34. Write a PHP program to accept a sentence from the user, convert the sentence into an array
of words, and use appropriate PHP string and array functions to count the total number of
words and determine the frequency of each word. Display each word along with its
frequency. -->
<!DOCTYPE html>
<html>
<head>
    <title>Word Frequency Counter</title>
</head>
<body>

<h2>Word Frequency Counter</h2>

<form method="POST">
    Enter a sentence:
    <br><br>

    <textarea name="sentence" rows="4" cols="40"
    required></textarea>

    <br><br>
    <input type="submit" name="submit" value="Count Words">
</form>

<?php
if (isset($_POST['submit'])) {

    // Accept and clean the sentence
    $sentence = trim($_POST['sentence']);

    // Convert sentence into lowercase
    $sentence = strtolower($sentence);

    // Count total number of words
    $totalWords = str_word_count($sentence);

    // Convert sentence into an array of words
    $words = str_word_count($sentence, 1);

    // Count frequency of each word
    $frequency = array_count_values($words);

    echo "<h3>Total Number of Words: $totalWords</h3>";

    echo "<h3>Word Frequency:</h3>";

    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>Word</th><th>Frequency</th></tr>";

    foreach ($frequency as $word => $count) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($word) . "</td>";
        echo "<td>" . $count . "</td>";
        echo "</tr>";
    }

    echo "</table>";
}
?>

</body>
</html>
