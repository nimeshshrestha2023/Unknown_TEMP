<!-- 26. Write a PHP program to accept a sentence from the user through an HTML form and use
appropriate built-in string functions to display the number of characters, number of words,
uppercase and lowercase versions, reversed string, trimmed string, position of a specified
word, and the sentence after replacing a specified word with another word. -->


<!DOCTYPE html>
<html>
<head>
    <title>PHP String Functions</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h2 {
            text-align: center;
        }

        form {
            width: 60%;
            margin: 20px auto;
            padding: 15px;
            border: 1px solid black;
        }

        input, textarea {
            width: 95%;
            padding: 8px;
            margin: 8px 0;
        }

        button {
            padding: 10px 20px;
        }

        table {
            border-collapse: collapse;
            width: 70%;
            margin: 20px auto;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: lightblue;
        }
    </style>
</head>
<body>

    <h2>PHP String Functions</h2>

    <form method="POST">
        <label>Enter a Sentence:</label>
        <textarea name="sentence" required></textarea>

        <label>Word to Search:</label>
        <input type="text" name="search" required>

        <label>Replacement Word:</label>
        <input type="text" name="replace" required>

        <button type="submit" name="submit">Process String</button>
    </form>

    <?php
        if (isset($_POST['submit'])) {

            // Accepting user input
            $sentence = $_POST['sentence'];
            $search = $_POST['search'];
            $replace = $_POST['replace'];

            // Performing string operations
            $trimmed = trim($sentence);
            $position = strpos($sentence, $search);

            // Displaying results
            echo "<table>";
            echo "<tr><th>Operation</th><th>Result</th></tr>";
            echo "<tr><td>Original Sentence</td><td>"
                . htmlspecialchars($sentence) . "</td></tr>";
            echo "<tr><td>Number of Characters</td><td>"
                . strlen($sentence) . "</td></tr>";
            echo "<tr><td>Number of Words</td><td>"
                . str_word_count($sentence) . "</td></tr>";
            echo "<tr><td>Uppercase</td><td>"
                . htmlspecialchars(strtoupper($sentence)) . "</td></tr>";

            echo "<tr><td>Lowercase</td><td>"
                . htmlspecialchars(strtolower($sentence)) . "</td></tr>";

            echo "<tr><td>Reversed String</td><td>"
                . htmlspecialchars(strrev($sentence)) . "</td></tr>";

            echo "<tr><td>Trimmed String</td><td>"
                . htmlspecialchars($trimmed) . "</td></tr>";

            echo "<tr><td>Position of Specified Word</td><td>";

            if ($position !== false) {
                echo $position;
            } else {
                echo "Word not found";
            }
            echo "</td></tr>";
            echo "</table>";
        }
    ?>

</body>
</html>
