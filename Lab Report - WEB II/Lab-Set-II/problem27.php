<!-- 27. Write a PHP program to accept two strings and an email address from the user. Use
appropriate built-in PHP string functions to compare the two strings, search for a specified
substring, extract a substring, and separate the username and domain from the email
address. Display the results of each operation. -->
<!DOCTYPE html>
<html>
<head>
    <title>PHP String Operations</title>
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

        input {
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

    <h2>PHP String Operations</h2>

    <form method="POST">
        <label>Enter First String:</label>
        <input type="text" name="str1" required>

        <label>Enter Second String:</label>
        <input type="text" name="str2" required>

        <label>Enter Substring to Search:</label>
        <input type="text" name="search" required>

        <label>Starting Position:</label>
        <input type="number" name="start" min="0" required>

        <label>Length of Substring:</label>
        <input type="number" name="length" min="0" required>

        <label>Enter Email Address:</label>
        <input type="email" name="email" required>

        <button type="submit" name="submit">
            Perform Operations
        </button>
    </form>

    <?php
        if (isset($_POST['submit'])) {

            // Accepting user input
            $str1 = $_POST['str1'];
            $str2 = $_POST['str2'];
            $search = $_POST['search'];
            $start = (int) $_POST['start'];
            $length = (int) $_POST['length'];
            $email = $_POST['email'];

            // Comparing two strings
            $comparison = strcmp($str1, $str2);

            if ($comparison == 0) {
                $compareResult = "Both strings are equal";
            } else {
                $compareResult = "Both strings are not equal";
            }

            // Searching for a substring
            $position = strpos($str1, $search);

            // Extracting a substring
            $extracted = substr($str1, $start, $length);

            // Separating username and domain
            $emailParts = explode("@", $email);

            $username = $emailParts[0];
            $domain = $emailParts[1];

            // Displaying results
            echo "<table>";

            echo "<tr><th>Operation</th><th>Result</th></tr>";

            echo "<tr><td>First String</td><td>"
                . htmlspecialchars($str1) . "</td></tr>";

            echo "<tr><td>Second String</td><td>"
                . htmlspecialchars($str2) . "</td></tr>";

            echo "<tr><td>String Comparison</td><td>"
                . $compareResult . "</td></tr>";

            echo "<tr><td>Substring Search Position</td><td>";

            if ($position !== false) {
                echo $position;
            } else {
                echo "Substring not found";
            }

            echo "</td></tr>";

            echo "<tr><td>Extracted Substring</td><td>"
                . htmlspecialchars($extracted) . "</td></tr>";

            echo "<tr><td>Email Username</td><td>"
                . htmlspecialchars($username) . "</td></tr>";

            echo "<tr><td>Email Domain</td><td>"
                . htmlspecialchars($domain) . "</td></tr>";

            echo "</table>";
        }
    ?>

</body>
</html>
