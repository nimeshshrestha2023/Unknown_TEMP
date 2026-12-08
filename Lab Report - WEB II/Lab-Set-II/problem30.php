<!--  30. Write a PHP program to store the marks of 10 students in an array and use appropriate
built-in array functions to calculate and display the total marks, average marks, highest
marks, lowest marks, sorted marks in ascending and descending order, and the number of
students. -->
<!DOCTYPE html>
<html>
<head>
    <title>Student Marks Calculation</title>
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

    <h2>Student Marks Calculation</h2>

    <?php
        // Creating an array of 10 students' marks
        $marks = [
            75, 80, 65, 90, 55,
            85, 70, 95, 60, 78
        ];

        // Calculating total marks
        $total = array_sum($marks);

        // Counting number of students
        $students = count($marks);

        // Calculating average marks
        $average = $total / $students;

        // Finding highest and lowest marks
        $highest = max($marks);
        $lowest = min($marks);

        // Sorting marks in ascending order
        $ascending = $marks;
        sort($ascending);

        // Sorting marks in descending order
        $descending = $marks;
        rsort($descending);
    ?>

    <table>
        <tr>
            <th>Operation</th>
            <th>Result</th>
        </tr>

        <tr>
            <td>Original Marks</td>
            <td><?php echo implode(", ", $marks); ?></td>
        </tr>

        <tr>
            <td>Total Marks</td>
            <td><?php echo $total; ?></td>
        </tr>

        <tr>
            <td>Number of Students</td>
            <td><?php echo $students; ?></td>
        </tr>

        <tr>
            <td>Average Marks</td>
            <td><?php echo number_format($average, 2); ?></td>
        </tr>

        <tr>
            <td>Highest Marks</td>
            <td><?php echo $highest; ?></td>
        </tr>

        <tr>
            <td>Lowest Marks</td>
            <td><?php echo $lowest; ?></td>
        </tr>

        <tr>
            <td>Ascending Order</td>
            <td><?php echo implode(", ", $ascending); ?></td>
        </tr>

        <tr>
            <td>Descending Order</td>
            <td><?php echo implode(", ", $descending); ?></td>
        </tr>
    </table>

</body>
</html>
