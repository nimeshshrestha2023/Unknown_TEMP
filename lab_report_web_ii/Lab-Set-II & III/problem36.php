<!-- 36. Write a PHP program that accepts a sentence and student information through an HTML
form and demonstrates appropriate built-in string and array functions. The program should
process the sentence by performing character counting, word counting, case conversion,
reversing, searching, and replacement, and should process the student data by performing
searching, sorting, counting, adding, removing, and calculating total and average marks.
Display all processed results in a clear and properly formatted HTML output. -->
<!DOCTYPE html>
<html>
<head>
    <title>String and Array Operations</title>
</head>
<body>

<h2>String and Student Operations</h2>

<form method="POST">
    <h3>Sentence Information</h3>

    Sentence:
    <textarea name="sentence" required></textarea><br><br>

    Search Word:
    <input type="text" name="search" required><br><br>

    Replace With:
    <input type="text" name="replace" required><br><br>

    <h3>Student Information</h3>

    Student Names (comma separated):
    <input type="text" name="names" required><br><br>

    Student Marks (comma separated):
    <input type="text" name="marks" required><br><br>

    Search Student:
    <input type="text" name="find" required><br><br>

    Add Student Name:
    <input type="text" name="addName"><br><br>

    Add Student Marks:
    <input type="number" name="addMark"><br><br>

    Remove Student:
    <input type="text" name="remove"><br><br>

    <input type="submit" name="submit" value="Process">
</form>

<?php
if (isset($_POST['submit'])) {

    // String operations
    $sentence = trim($_POST['sentence']);
    $search = $_POST['search'];
    $replace = $_POST['replace'];

    echo "<h3>String Operations</h3>";
    echo "Characters: " . strlen($sentence) . "<br>";
    echo "Words: " . str_word_count($sentence) . "<br>";
    echo "Uppercase: " . strtoupper($sentence) . "<br>";
    echo "Lowercase: " . strtolower($sentence) . "<br>";
    echo "Reverse: " . strrev($sentence) . "<br>";

    echo "Search: ";
    echo strpos($sentence, $search) !== false ? "Found" : "Not Found";

    echo "<br>Replacement: " .
         str_replace($search, $replace, $sentence);

    // Create student associative array
    $names = array_map('trim', explode(',', $_POST['names']));
    $marks = array_map('trim', explode(',', $_POST['marks']));

    if (count($names) != count($marks) || in_array('', $names)
        || in_array('', $marks) || !count($names)) {
        echo "<p>Please enter matching student names and marks.</p>";
        exit;
    }

    $students = array_combine($names, array_map('floatval', $marks));

    // Search student
    echo "<h3>Student Operations</h3>";

    $find = $_POST['find'];

    if (array_key_exists($find, $students)) {
        echo "Student Found: $find - " . $students[$find] . " marks<br>";
    } else {
        echo "Student Not Found<br>";
    }

    // Add student
    $addName = trim($_POST['addName']);
    $addMark = $_POST['addMark'];

    if ($addName != '' && $addMark !== '') {
        $students[$addName] = (float)$addMark;
    }

    // Remove student
    $remove = trim($_POST['remove']);
    if ($remove != '') {
        unset($students[$remove]);
    }

    // Sort by marks
    asort($students);

    // Calculate total and average
    $total = array_sum($students);
    $count = count($students);
    $average = $count > 0 ? $total / $count : 0;

    // Display student records
    echo "<h3>Student Records</h3>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>Name</th><th>Marks</th></tr>";

    foreach ($students as $name => $mark) {
        echo "<tr><td>" . htmlspecialchars($name) .
             "</td><td>$mark</td></tr>";
    }

    echo "</table>";

    echo "<p>Total Students: $count</p>";
    echo "<p>Total Marks: $total</p>";
    echo "<p>Average Marks: " . number_format($average, 2) . "</p>";
}
?>

</body>
</html>
