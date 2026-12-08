<!-- 31. Write a PHP program to create two arrays containing the names of students from Class A
and Class B. Use array_merge() to combine the arrays, array_intersect() to identify students
common to both classes, and array_diff() to identify students who are present only in Class
A. Display all results. -->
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

    <h2>Class A and Class B Students</h2>

    <?php
        // Creating an array for Class A
        $classA = [
            "Ram",
            "Shyam",
            "Hari",
            "Sita",
            "Gita"
        ];

        // Creating an array for Class B
        $classB = [
            "Sita",
            "Gita",
            "Mohan",
            "Rita",
            "Kiran"
        ];

        // Merging both arrays
        $merged = array_merge($classA, $classB);

        // Finding common students
        $common = array_intersect($classA, $classB);

        // Finding students only in Class A
        $onlyA = array_diff($classA, $classB);
    ?>

    <table>
        <tr>
            <th>Operation</th>
            <th>Result</th>
        </tr>

        <tr>
            <td>Class A Students</td>
            <td><?php echo implode(", ", $classA); ?></td>
        </tr>

        <tr>
            <td>Class B Students</td>
            <td><?php echo implode(", ", $classB); ?></td>
        </tr>

        <tr>
            <td>Merged Arrays</td>
            <td><?php echo implode(", ", $merged); ?></td>
        </tr>

        <tr>
            <td>Common Students</td>
            <td><?php echo implode(", ", $common); ?></td>
        </tr>

        <tr>
            <td>Students Only in Class A</td>
            <td><?php echo implode(", ", $onlyA); ?></td>
        </tr>
    </table>

</body>
</html>
