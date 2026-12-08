<!-- 25. Write a PHP program to demonstrate different array functions for searching, sorting,
counting, and processing elements of an array. -->
<!DOCTYPE html>
<html>
<head>
    <title>PHP Array Functions</title>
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

    <h2>Demonstration of PHP Array Functions</h2>

    <?php
        // Creating an array
        $numbers = [40, 10, 30, 20, 50];

        // Searching an element
        $searchValue = 30;
        $exists = in_array($searchValue, $numbers);
        $position = array_search($searchValue, $numbers);

        // Sorting in ascending order
        $ascending = $numbers;
        sort($ascending);

        // Sorting in descending order
        $descending = $numbers;
        rsort($descending);

        // Counting array elements
        $totalElements = count($numbers);

        // Calculating sum of elements
        $sum = array_sum($numbers);

        // Reversing array elements
        $reversed = array_reverse($numbers);
    ?>

    <table>
        <tr>
            <th>Operation</th>
            <th>Result</th>
        </tr>

        <tr>
            <td>Original Array</td>
            <td><?php echo implode(", ", $numbers); ?></td>
        </tr>

        <tr>
            <td>Search for 30</td>
            <td><?php echo $exists ? "Element Found" : "Element Not Found"; ?></td>
        </tr>

        <tr>
            <td>Position of 30</td>
            <td><?php echo $position; ?></td>
        </tr>

        <tr>
            <td>Ascending Order</td>
            <td><?php echo implode(", ", $ascending); ?></td>
        </tr>
        <tr>
            <td>Descending Order</td>
            <td><?php echo implode(", ", $descending); ?></td>
        </tr>
        <tr>
            <td>Total Elements</td>
            <td><?php echo $totalElements; ?></td>
        </tr>
        <tr>
            <td>Sum of Elements</td>
            <td><?php echo $sum; ?></td>
        </tr>
        <tr>
            <td>Reversed Array</td>
            <td><?php echo implode(", ", $reversed); ?></td>
        </tr>
    </table>

</body>
</html>
