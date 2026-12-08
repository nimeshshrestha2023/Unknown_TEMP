<!-- 35. Write a PHP program to create a multidimensional array containing the roll number, name,
course, and marks of at least five students. Use appropriate string and array functions to
format student names, search for a student by roll number or name, sort the records by
marks, calculate the average marks, and display the complete records in an HTML table. -->


<?php
// Create a multidimensional array of students
$students = array(
    array(
        "roll" => 101,
        "name" => "ram bahadur",
        "course" => "BIM",
        "marks" => 85
    ),
    array(
        "roll" => 102,
        "name" => "shyam kumar",
        "course" => "BCA",
        "marks" => 75
    ),
    array(
        "roll" => 103,
        "name" => "hari prasad",
        "course" => "BIM",
        "marks" => 90
    ),
    array(
        "roll" => 104,
        "name" => "sita sharma",
        "course" => "BCA",
        "marks" => 80
    ),
    array(
        "roll" => 105,
        "name" => "gita rai",
        "course" => "BIM",
        "marks" => 70
    )
);

// Format student names
foreach ($students as $key => $student) {
    $students[$key]["name"] = ucwords(strtolower($student["name"]));
}

// Search student by roll number or name
$searchRoll = 103;
$searchName = "Sita Sharma";

$found = false;

foreach ($students as $student) {
    if (
        $student["roll"] == $searchRoll ||
        strtolower($student["name"]) == strtolower($searchName)
    ) {
        echo "<h3>Search Result:</h3>";
        echo "Roll Number: " . $student["roll"] . "<br>";
        echo "Name: " . $student["name"] . "<br>";
        echo "Course: " . $student["course"] . "<br>";
        echo "Marks: " . $student["marks"] . "<br>";

        $found = true;
    }
}

if (!$found) {
    echo "<h3>Student not found!</h3>";
}

// Extract marks from student records
$marks = array_column($students, "marks");

// Calculate average marks
$average = array_sum($marks) / count($marks);

echo "<h3>Average Marks: " . number_format($average, 2) . "</h3>";

// Sort students by marks in descending order
usort($students, function($a, $b) {
    return $b["marks"] <=> $a["marks"];
});

// Display complete student records
echo "<h3>Student Records (Sorted by Marks):</h3>";

echo "<table border='1' cellpadding='8'>";
echo "<tr>
        <th>Roll Number</th>
        <th>Name</th>
        <th>Course</th>
        <th>Marks</th>
      </tr>";

foreach ($students as $student) {
    echo "<tr>";
    echo "<td>" . $student["roll"] . "</td>";
    echo "<td>" . htmlspecialchars($student["name"]) . "</td>";
    echo "<td>" . htmlspecialchars($student["course"]) . "</td>";
    echo "<td>" . $student["marks"] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
