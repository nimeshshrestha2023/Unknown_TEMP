<!-- 54. Create two tables named courses and students and develop a PHP program to perform
CRUD operations.
The courses table should contain:
• id
• title
• duration
• status
• created_at
• updated_at
The students table should contain:
• id
• name
• course_id(Foreign key)
• fee
• rollno
• phone
• address
• dob
• status
• created_at
• updated_at -->
<?php
$conn = new mysqli("127.0.0.1", "root", "nimesh123@??", "college_db", 3306);

if ($conn->connect_errno != 0) {
    die("Connection failed!".$conn->connect_error);
}

echo "Connection successful!";

$message = "";

// Course CRUD
if (isset($_POST['save_course'])) {
    $id = $_POST['course_id'];
    $title = trim($_POST['title']);
    $duration = trim($_POST['duration']);
    $status = $_POST['course_status'];

    if ($title == "" || $duration == "" ||
        !in_array($status, ["Active", "Inactive"])) {
        $message = "Invalid course details!";
    } else {
        if ($id == "") {
            $stmt = $conn->prepare(
                "INSERT INTO courses (title, duration, status)
                 VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $title, $duration, $status);
        } else {
            $stmt = $conn->prepare(
                "UPDATE courses SET title=?, duration=?, status=?
                 WHERE id=?"
            );
            $stmt->bind_param("sssi", $title, $duration, $status, $id);
        }

        $stmt->execute();
        $message = "Course saved successfully!";
        $stmt->close();
    }
}

// Student CRUD
if (isset($_POST['save_student'])) {
    $id = $_POST['student_id'];
    $name = trim($_POST['name']);
    $course_id = $_POST['course_id'];
    $fee = $_POST['fee'];
    $rollno = trim($_POST['rollno']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $dob = $_POST['dob'];
    $status = $_POST['student_status'];

    if ($name == "" || !filter_var($fee, FILTER_VALIDATE_FLOAT)
        || $fee < 0 || !preg_match("/^[0-9]{10}$/", $phone)
        || $rollno == "" || $address == ""
        || !in_array($status, ["Active", "Inactive"])
        || !DateTime::createFromFormat('!Y-m-d', $dob)
        || DateTime::createFromFormat('!Y-m-d', $dob)->format('Y-m-d') !== $dob
        || $dob > date('Y-m-d')) {
        $message = "Invalid student details!";
    } else {
        if ($id == "") {
            $stmt = $conn->prepare(
                "INSERT INTO students
                (name, course_id, fee, rollno, phone, address, dob, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "sidsssss", $name, $course_id, $fee, $rollno,
                $phone, $address, $dob, $status
            );
        } else {
            $stmt = $conn->prepare(
                "UPDATE students SET name=?, course_id=?, fee=?,
                rollno=?, phone=?, address=?, dob=?, status=?
                WHERE id=?"
            );
            $stmt->bind_param(
                "sidsssssi", $name, $course_id, $fee, $rollno,
                $phone, $address, $dob, $status, $id
            );
        }

        if ($stmt->execute()) {
            $message = "Student saved successfully!";
        } else {
            $message = "Unable to save student. Check the roll number and course.";
        }
        $stmt->close();
    }
}

// Delete course or student
if (isset($_GET['delete_course'])) {
    $id = (int) $_GET['delete_course'];
    $stmt = $conn->prepare("DELETE FROM courses WHERE id=?");
    $stmt->bind_param("i", $id);
    $message = $stmt->execute()
        ? "Course deleted successfully!"
        : "Cannot delete a course assigned to students.";
    $stmt->close();
}

if (isset($_GET['delete_student'])) {
    $id = (int) $_GET['delete_student'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $message = "Student deleted successfully!";
}

// Fetch courses and students
$courses = $conn->query("SELECT * FROM courses ORDER BY id DESC");
$students = $conn->query(
    "SELECT students.*, courses.title
     FROM students
     JOIN courses ON students.course_id = courses.id
     ORDER BY students.id DESC"
);
?>

<!DOCTYPE html>
<html>
<body>

<h2>College Management System</h2>
<p><?php echo htmlspecialchars($message); ?></p>

<h3>Add Course</h3>
<form method="POST">
    <input type="hidden" name="course_id">

    Title:
    <input type="text" name="title" required>

    Duration:
    <input type="text" name="duration" required>

    Status:
    <select name="course_status">
        <option>Active</option>
        <option>Inactive</option>
    </select>

    <button name="save_course">Save Course</button>
</form>

<h3>Course Records</h3>
<table border="1" cellpadding="8">
<tr>
    <th>ID</th><th>Title</th><th>Duration</th>
    <th>Status</th><th>Action</th>
</tr>

<?php while ($row = $courses->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['title']); ?></td>
    <td><?php echo htmlspecialchars($row['duration']); ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
        <a href="?delete_course=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

<hr>

<h3>Add Student</h3>
<form method="POST">
    <input type="hidden" name="student_id">

    Name:
    <input type="text" name="name" required><br><br>

    Course:
    <select name="course_id" required>
        <option value="">Select Course</option>
        <?php
        $courseList = $conn->query("SELECT * FROM courses WHERE status='Active'");
        while ($c = $courseList->fetch_assoc()) {
            echo "<option value='{$c['id']}'>"
                . htmlspecialchars($c['title']) . "</option>";
        }
        ?>
    </select><br><br>

    Fee:
    <input type="number" name="fee" min="0" step="0.01" required><br><br>

    Roll Number:
    <input type="text" name="rollno" required><br><br>

    Phone:
    <input type="text" name="phone" required><br><br>

    Address:
    <input type="text" name="address" required><br><br>

    Date of Birth:
    <input type="date" name="dob" required><br><br>

    Status:
    <select name="student_status">
        <option>Active</option>
        <option>Inactive</option>
    </select><br><br>

    <button name="save_student">Save Student</button>
</form>

<h3>Student Records</h3>
<table border="1" cellpadding="8">
<tr>
    <th>ID</th><th>Name</th><th>Course</th>
    <th>Fee</th><th>Roll No</th><th>Phone</th>
    <th>Address</th><th>DOB</th><th>Status</th><th>Action</th>
</tr>

<?php while ($row = $students->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo htmlspecialchars($row['title']); ?></td>
    <td><?php echo $row['fee']; ?></td>
    <td><?php echo htmlspecialchars($row['rollno']); ?></td>
    <td><?php echo htmlspecialchars($row['phone']); ?></td>
    <td><?php echo htmlspecialchars($row['address']); ?></td>
    <td><?php echo $row['dob']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
        <a href="?delete_student=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>