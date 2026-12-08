<!--  23. Write a PHP script to create an associative array containing student/person information
such as name, address, email, phone, and website, and display the array contents in an
HTML table.
Example data:
$info = [
'name' => 'Ram Bahadur',
'address' => 'Lalitpur',
'email' => 'info@ram.com',
'phone' => 98454545,
'website' => 'www.ram.com'
];  -->
<!DOCTYPE html>
<html>
<head>
    <title>Person Information</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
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

        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>Person Information</h2>

    <?php
        // Creating an associative array
        $info = [
            'name' => 'Ram Bahadur',
            'address' => 'Lalitpur',
            'email' => 'info@ram.com',
            'phone' => 98454545,
            'website' => 'www.ram.com'
        ];
    ?>

    <table>
        <tr>
            <th>Information</th>
            <th>Details</th>
        </tr>
        <?php
            // Displaying array contents
            foreach ($info as $key => $value) {
                echo "<tr>";
                echo "<td>" . ucfirst($key) . "</td>";
                echo "<td>" . $value . "</td>";
                echo "</tr>";
            }
        ?>
    </table>

</body>
</html>
