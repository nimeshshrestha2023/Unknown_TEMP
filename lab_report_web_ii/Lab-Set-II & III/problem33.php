<!-- 33. Write a PHP program to create an array containing 10 student names and demonstrate the
use of array_slice() and array_splice() to extract a selected group of students, remove specified
elements, and replace selected elements. Display the array before and after each operation. -->
<?php
// Create an array containing 10 student names
$students = array(
    "Ram", "Shyam", "Hari", "Sita", "Gita",
    "Mohan", "Rita"
);

// 1. Extract selected students using array_slice()
echo "<h3>Extract Students using array_slice():</h3>";

$selected = array_slice($students, 2, 4);
print_r($selected);

// Display original array after array_slice()
echo "<h3>Original Array after array_slice():</h3>";
print_r($students);

// 2. Remove selected students using array_splice()
echo "<h3>Before Removing Students:</h3>";
print_r($students);

array_splice($students, 2, 2);

echo "<h3>After Removing Students:</h3>";
print_r($students);

// 3. Replace selected students using array_splice()
echo "<h3>Before Replacing Students:</h3>";
print_r($students);

array_splice($students, 1, 2, array("Suresh", "Nisha"));

echo "<h3>After Replacing Students:</h3>";
print_r($students);
?>
