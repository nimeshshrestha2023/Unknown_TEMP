<!-- 46. Write a PHP program to create a student record system using a text or CSV file. The
system should allow the user to add, display, search, update, and delete student records. -->


<?php
$file = "students.csv";
$message = "";

// Add student
if (isset($_POST['add'])) {
    $f = fopen($file, "a");
    fputcsv($f, [
        $_POST['roll'],
        $_POST['name'],
        $_POST['course'],
        $_POST['marks']
    ]);
    fclose($f);
    $message = "Student added successfully!";
}

// Read records
$students = file_exists($file)
    ? array_map('str_getcsv', file($file))
    : [];

// Search student
if (isset($_POST['search'])) {
    $found = false;

    foreach ($students as $s) {
        if ($s[0] == $_POST['roll']) {
            $message = "Found: " . implode(" | ", $s);
            $found = true;
            break;
        }
    }

    if (!$found) $message = "Student not found!";
}

// Update student
if (isset($_POST['update'])) {
    foreach ($students as &$s) {
        if ($s[0] == $_POST['roll']) {
            $s[1] = $_POST['name'];
            $s[2] = $_POST['course'];
            $s[3] = $_POST['marks'];
            $message = "Student updated successfully!";
        }
    }
    unset($s);
    file_put_contents($file, "");
    $f = fopen($file, "w");
    foreach ($students as $s) fputcsv($f, $s);
    fclose($f);
}

// Delete student
if (isset($_POST['delete'])) {
    $students = array_filter($students, function($s) {
        return $s[0] != $_POST['roll'];
    });

    $f = fopen($file, "w");
    foreach ($students as $s) fputcsv($f, $s);
    fclose($f);

    $message = "Student deleted successfully!";
}

// Refresh records after operations
$students = file_exists($file)
    ? array_map('str_getcsv', file($file))
    : [];
?>

<!DOCTYPE html>
<html>
<body>

<h2>Student Record System</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">
    Roll Number:
    <input type="number" name="roll" required><br><br>

    Name:
    <input type="text" name="name"><br><br>

    Course:
    <input type="text" name="course"><br><br>

    Marks:
    <input type="number" name="marks"><br><br>

    <button name="add">Add</button>
    <button name="search">Search</button>
    <button name="update">Update</button>
    <button name="delete">Delete</button>
</form>

<h3>Student Records</h3>

<table border="1" cellpadding="8">
<tr>
    <th>Roll</th>
    <th>Name</th>
    <th>Course</th>
    <th>Marks</th>
</tr>

<?php foreach ($students as $s) { ?>
<tr>
    <?php foreach ($s as $value) { ?>
        <td><?php echo htmlspecialchars($value); ?></td>
    <?php } ?>
</tr>
<?php } ?>

</table>

</body>
</html>
