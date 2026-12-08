<!-- 28. Write a PHP program to accept a person's name, email address, and a sentence through an
HTML form. Use appropriate built-in string functions to remove unnecessary whitespace,
convert the name to proper case, convert the email address to lowercase, count the words,
and check whether the sentence is a palindrome. Display the original and processed values. -->
<!DOCTYPE html>
<html>
<head>
    <title>PHP String Processing</title>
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

    <h2>PHP String Processing</h2>

    <form method="POST">
        <label>Enter Your Name:</label>
        <input type="text" name="name" required>

        <label>Enter Your Email:</label>
        <input type="email" name="email" required>

        <label>Enter a Sentence:</label>
        <textarea name="sentence" required></textarea>

        <button type="submit" name="submit">
            Process Information
        </button>
    </form>

    <?php
        if (isset($_POST['submit'])) {

            // Accepting user input
            $name = $_POST['name'];
            $email = $_POST['email'];
            $sentence = $_POST['sentence'];

            // Removing unnecessary whitespace
            $cleanName = trim($name);
            $cleanEmail = trim($email);
            $cleanSentence = trim($sentence);

            // Converting name to proper case
            $properName = ucwords(strtolower($cleanName));

            // Converting email to lowercase
            $lowerEmail = strtolower($cleanEmail);

            // Counting words
            $wordCount = str_word_count($cleanSentence);

            // Checking palindrome
            $processedSentence = strtolower(
                str_replace(' ', '', $cleanSentence)
            );

            if ($processedSentence == strrev($processedSentence)) {
                $result = "The sentence is a palindrome";
            } else {
                $result = "The sentence is not a palindrome";
            }
    ?>

    <table>
        <tr>
            <th>Operation</th>
            <th>Result</th>
        </tr>

        <tr>
            <td>Original Name</td>
            <td><?php echo htmlspecialchars($name); ?></td>
        </tr>

        <tr>
            <td>Processed Name</td>
            <td><?php echo htmlspecialchars($properName); ?></td>
        </tr>

        <tr>
            <td>Original Email</td>
            <td><?php echo htmlspecialchars($email); ?></td>
        </tr>

        <tr>
            <td>Processed Email</td>
            <td><?php echo htmlspecialchars($lowerEmail); ?></td>
        </tr>

        <tr>
            <td>Original Sentence</td>
            <td><?php echo htmlspecialchars($sentence); ?></td>
        </tr>

        <tr>
            <td>Processed Sentence</td>
            <td><?php echo htmlspecialchars($cleanSentence); ?></td>
        </tr>

        <tr>
            <td>Number of Words</td>
            <td><?php echo $wordCount; ?></td>
        </tr>

        <tr>
            <td>Palindrome Check</td>
            <td><?php echo $result; ?></td>
        </tr>
    </table>

    <?php
        }
    ?>

</body>
</html>
