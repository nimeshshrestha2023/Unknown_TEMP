<!-- 56. Write a PHP and MySQL program to retrieve student marks from a database, calculate
total marks, percentage, and grade, and display the result in a formatted mark sheet. -->
<?php
$conn = new mysqli("localhost", "root", "nimesh123@??", "marks_db");

if ($conn->connect_error) {
    die("Database connection failed!");
}

$result = $conn->query("SELECT * FROM students WHERE id=1");

if ($row = $result->fetch_assoc()) {
    $marks = [
        "PHP" => $row['php'],
        "DBMS" => $row['dbms'],
        "Networking" => $row['networking'],
        "Statistics" => $row['statistics'],
        "Accounting" => $row['accounting']
    ];

    $total = array_sum($marks);
    $percentage = $total / 5;

    if (min($marks) < 40) {
        $grade = "Fail";
    } elseif ($percentage >= 80) {
        $grade = "A";
    } elseif ($percentage >= 70) {
        $grade = "B";
    } elseif ($percentage >= 60) {
        $grade = "C";
    } elseif ($percentage >= 50) {
        $grade = "D";
    } else {
        $grade = "E";
    }
} else {
    die("Student record not found!");
}
?>

<!DOCTYPE html>
<html>
<body>

<h2 align="center">Student Mark Sheet</h2>

<p>Name: <?php echo htmlspecialchars($row['name']); ?></p>
<p>Roll Number: <?php echo htmlspecialchars($row['rollno']); ?></p>

<table border="1" cellpadding="10">
<tr>
    <th>Subject</th>
    <th>Full Marks</th>
    <th>Obtained Marks</th>
</tr>

<?php foreach ($marks as $subject => $mark) { ?>
<tr>
    <td><?php echo $subject; ?></td>
    <td>100</td>
    <td><?php echo $mark; ?></td>
</tr>
<?php } ?>

<tr>
    <th>Total</th>
    <th>500</th>
    <th><?php echo $total; ?></th>
</tr>
</table>

<h3>Percentage: <?php echo number_format($percentage, 2); ?>%</h3>
<h3>Grade: <?php echo $grade; ?></h3>

</body>
</html>
