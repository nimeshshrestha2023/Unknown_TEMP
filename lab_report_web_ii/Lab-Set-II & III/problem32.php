<!-- 32. Write a PHP program to create an associative array containing student names and their
marks. Use appropriate built-in array functions to display the keys and values, search for a
specified student, sort the records by student name in ascending and descending order, and
sort the records by marks in ascending and descending order. -->
<?php
// Create an associative array of students and their marks
$students = array(
    "Ram" => 75,
    "Shyam" => 85,
    "Hari" => 65,
    "Sita" => 90,
    "Gita" => 80
);

// Display all student names (keys)
echo "<h3>Student Names:</h3>";
print_r(array_keys($students));

// Display all marks (values)
echo "<h3>Student Marks:</h3>";
print_r(array_values($students));

// Search for a specified student
$searchName = "Sita";

echo "<h3>Search Student:</h3>";

if (array_key_exists($searchName, $students)) {
    echo $searchName . " scored " . $students[$searchName] . " marks.";
} else {
    echo $searchName . " was not found.";
}

// Sort by student name in ascending order
$ascendingName = $students;
ksort($ascendingName);

echo "<h3>Sort by Name (Ascending):</h3>";
print_r($ascendingName);

// Sort by student name in descending order
$descendingName = $students;
krsort($descendingName);

echo "<h3>Sort by Name (Descending):</h3>";
print_r($descendingName);

// Sort by marks in ascending order
$ascendingMarks = $students;
asort($ascendingMarks);

echo "<h3>Sort by Marks (Ascending):</h3>";
print_r($ascendingMarks);

// Sort by marks in descending order
$descendingMarks = $students;
arsort($descendingMarks);

echo "<h3>Sort by Marks (Descending):</h3>";
print_r($descendingMarks);
?>
