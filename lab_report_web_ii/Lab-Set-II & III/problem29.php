<!-- 29. Write a PHP program to create an array containing the names of 10 students and use
appropriate built-in array functions to count the elements, search for a specified student,
sort the names in ascending and descending order, reverse the array, add new elements,
remove elements, and remove duplicate values. Display the array after each major
operation. -->
<!DOCTYPE html>
<html>
<head>
    <title>PHP Array Operations</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h2 {
            text-align: center;
        }

        table {
            border-collapse: collapse;
            width: 75%;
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

    <h2>PHP Student Array Operations</h2>

    <?php
        // Creating an array of 10 students
        $students = [
            "Ram", "Shyam", "Hari", "Sita", "Gita",
            "Rita", "Mohan", "Rohan", "Anita", "Kiran"
        ];

        // Function to display array contents
        function displayArray($array) {
            return implode(", ", $array);
        }
    ?>

    <table>
        <tr>
            <th>Operation</th>
            <th>Result</th>
        </tr>

        <tr>
            <td>Original Array</td>
            <td><?php echo displayArray($students); ?></td>
        </tr>

        <?php
            // Counting elements
            echo "<tr><td>Total Students</td><td>"
                . count($students) . "</td></tr>";

            // Searching for a student
            $search = "Hari";

            if (in_array($search, $students)) {
                $searchResult = $search . " is found";
            } else {
                $searchResult = $search . " is not found";
            }

            echo "<tr><td>Search Student</td><td>"
                . $searchResult . "</td></tr>";

            // Sorting in ascending order
            $ascending = $students;
            sort($ascending);

            echo "<tr><td>Ascending Order</td><td>"
                . displayArray($ascending) . "</td></tr>";

            // Sorting in descending order
            $descending = $students;
            rsort($descending);

            echo "<tr><td>Descending Order</td><td>"
                . displayArray($descending) . "</td></tr>";

            // Reversing the array
            $reversed = array_reverse($students);

            echo "<tr><td>Reversed Array</td><td>"
                . displayArray($reversed) . "</td></tr>";

            // Adding new elements
            $added = $students;
            array_push($added, "Suresh", "Nisha");

            echo "<tr><td>After Adding Elements</td><td>"
                . displayArray($added) . "</td></tr>";

            // Removing the last element
            $removed = $added;
            array_pop($removed);

            echo "<tr><td>After Removing Element</td><td>"
                . displayArray($removed) . "</td></tr>";

            // Creating an array with duplicate values
            $duplicate = [
                "Ram", "Shyam", "Hari", "Sita",
                "Ram", "Gita", "Shyam", "Rita"
            ];

            // Removing duplicate values
            $unique = array_unique($duplicate);

            echo "<tr><td>Array With Duplicates</td><td>"
                . displayArray($duplicate) . "</td></tr>";

            echo "<tr><td>After Removing Duplicates</td><td>"
                . displayArray($unique) . "</td></tr>";
        ?>

    </table>

</body>
</html>
