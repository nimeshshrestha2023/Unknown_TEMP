<!--  24. Write a PHP script to store student information and subject marks in a multidimensional
array. Calculate the required result and display the student's mark sheet in an HTML
table. -->
<!DOCTYPE html>
<html>
<head>
    <title>Student Mark Sheet</title>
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
            text-align: center;
        }

        th {
            background-color: lightblue;
        }
    </style>
</head>
<body>

    <h2>Student Mark Sheet</h2>

    <?php
        // Creating a multidimensional array
        $student = [
            'name' => 'Ram Bahadur',
            'roll' => 101,
            'class' => 'BIM',
            'marks' => [
                'English' => 75,
                'Mathematics' => 80,
                'Computer' => 85,
                'Economics' => 70,
                'Accountancy' => 90
            ]
        ];

        // Calculating total marks
        $total = array_sum($student['marks']);

        // Calculating full marks
        $fullMarks = count($student['marks']) * 100;

        // Calculating percentage
        $percentage = ($total / $fullMarks) * 100;

        // Calculating result (minimum 40 marks in each subject)
        $result = "Pass";

        foreach ($student['marks'] as $mark) {
            if ($mark < 40) {
                $result = "Fail";
                break;
            }
        }
    ?>

    <table>
        <tr>
            <th colspan="2">Student Information</th>
        </tr>

        <tr>
            <td>Student Name</td>
            <td><?php echo $student['name']; ?></td>
        </tr>

        <tr>
            <td>Roll Number</td>
            <td><?php echo $student['roll']; ?></td>
        </tr>

        <tr>
            <td>Class</td>
            <td><?php echo $student['class']; ?></td>
        </tr>

        <tr>
            <th>Subject</th>
            <th>Marks Obtained</th>
        </tr>

        <?php
            foreach ($student['marks'] as $subject => $mark) {
                echo "<tr>";
                echo "<td>$subject</td>";
                echo "<td>$mark</td>";
                echo "</tr>";
            }
        ?>

        <tr>
            <th>Total Marks</th>
            <td><?php echo $total . " / " . $fullMarks; ?></td>
        </tr>
        <tr>
            <th>Percentage</th>
            <td><?php echo number_format($percentage, 2) . "%"; ?></td>
        </tr>
        <tr>
            <th>Result</th>
            <td><?php echo $result; ?></td>
        </tr>
    </table>

</body>
</html>
