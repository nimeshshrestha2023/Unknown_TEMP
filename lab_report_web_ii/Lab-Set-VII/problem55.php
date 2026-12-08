<!-- 55. Write a PHP and MySQL program to search and filter student records based on course,
status, or roll number and display the results in an HTML table. -->
<?php
$conn = new mysqli("localhost", "root", "", "college_db");

if ($conn->connect_error) {
    die("Database connection failed!");
}

$course = $_GET['course'] ?? "";
$status = $_GET['status'] ?? "";
$rollno = trim($_GET['rollno'] ?? "");

$sql = "SELECT s.*, c.title FROM students s
        JOIN courses c ON s.course_id = c.id
        WHERE c.id LIKE ? AND s.status LIKE ?
        AND s.rollno LIKE ?";

$stmt = $conn->prepare($sql);

$course = $course == "" ? "%" : $course;
$status = $status == "" ? "%" : $status;
$rollno = "%" . $rollno . "%";

$stmt->bind_param("sss", $course, $status, $rollno);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<body>

<h2>Search Student Records</h2>

<form method="GET">

    Course:
    <select name="course">
        <option value="">All Courses</option>
        <?php
        $courses = $conn->query("SELECT * FROM courses");
        while ($c = $courses->fetch_assoc()) {
            echo "<option value='{$c['id']}'>"
                . htmlspecialchars($c['title']) . "</option>";
        }
        ?>
    </select>

    Status:
    <select name="status">
        <option value="">All</option>
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select>

    Roll Number:
    <input type="text" name="rollno">

    <button type="submit">Search</button>
</form>

<h3>Student Records</h3>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Course</th>
    <th>Roll No</th>
    <th>Phone</th>
    <th>Status</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo htmlspecialchars($row['title']); ?></td>
    <td><?php echo htmlspecialchars($row['rollno']); ?></td>
    <td><?php echo htmlspecialchars($row['phone']); ?></td>
    <td><?php echo htmlspecialchars($row['status']); ?></td>
</tr>
<?php } ?>

</table>

<?php
if ($result->num_rows == 0) {
    echo "<p>No student records found!</p>";
}
$stmt->close();
$conn->close();
?>

</body>
</html>
