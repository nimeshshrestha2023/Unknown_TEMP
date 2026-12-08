<!-- 53. Write a PHP program to validate, store, list, update, and delete student records from a
MySQL database. Create a table containing appropriate fields such as:
• id
• name
• rank
• status
• image
• created_by
• updated_by   • created_at
• updated_at -->
<?php
$conn = new mysqli("localhost", "root", "", "student_db");

if ($conn->connect_error) {
    die("Database connection failed!");
}

$message = "";
$folder = "uploads/";

// Add and update records
if (isset($_POST['save'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $rank = $_POST['rank'];
    $status = $_POST['status'];
    $created_by = trim($_POST['created_by']);
    $updated_by = trim($_POST['updated_by']);

    if ($name == "" || !filter_var($rank, FILTER_VALIDATE_INT)
        || $rank < 1 || !in_array($status, ["Active", "Inactive"])) {
        $message = "Please enter valid student details!";
    } else {
        $image = $_POST['old_image'];

        if ($_FILES['image']['error'] == 0) {
            $file = $_FILES['image'];
            $mime = mime_content_type($file['tmp_name']);

            if (!in_array($mime, ["image/jpeg", "image/png"])
                || $file['size'] > 2 * 1024 * 1024) {
                $message = "Only JPG/PNG images up to 2 MB allowed!";
            } else {
                if (!is_dir($folder)) {
                    mkdir($folder, 0777, true);
                }

                $image = uniqid() . "." .
                    ($mime == "image/png" ? "png" : "jpg");

                move_uploaded_file($file['tmp_name'], $folder . $image);
            }
        } elseif ($id == "" || $image == "") {
            $message = "Please select a student image!";
        }

        if ($message == "") {
            if ($id == "") {
                $stmt = $conn->prepare(
                    "INSERT INTO students
                    (name, `rank`, status, image, created_by)
                    VALUES (?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "sisss", $name, $rank, $status, $image, $created_by
                );
            } else {
                $stmt = $conn->prepare(
                    "UPDATE students SET name=?, `rank`=?,
                    status=?, image=?, updated_by=? WHERE id=?"
                );

                $stmt->bind_param(
                    "sisssi", $name, $rank, $status,
                    $image, $updated_by, $id
                );
            }

            $stmt->execute();
            $message = "Record saved successfully!";
            $stmt->close();
        }
    }
}

// Delete record
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $message = "Record deleted successfully!";
}

// Edit record
$edit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $edit = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Display records
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<body>

<h2>Student Record Management</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST" enctype="multipart/form-data">

    <input type="hidden" name="id"
        value="<?php echo $edit['id'] ?? ''; ?>">

    <input type="hidden" name="old_image"
        value="<?php echo $edit['image'] ?? ''; ?>">

    Name:
    <input type="text" name="name"
        value="<?php echo htmlspecialchars($edit['name'] ?? ''); ?>"
        required><br><br>

    Rank:
    <input type="number" name="rank"
        value="<?php echo $edit['rank'] ?? ''; ?>"
        min="1" required><br><br>

    Status:
    <select name="status">
        <option value="Active"
            <?php if (($edit['status'] ?? '') == 'Active') echo 'selected'; ?>>
            Active
        </option>
        <option value="Inactive"
            <?php if (($edit['status'] ?? '') == 'Inactive') echo 'selected'; ?>>
            Inactive
        </option>
    </select><br><br>

    Image:
    <input type="file" name="image" accept=".jpg,.jpeg,.png"><br><br>

    Created By:
    <input type="text" name="created_by"
        value="<?php echo htmlspecialchars($edit['created_by'] ?? ''); ?>"
        <?php echo $edit ? 'readonly' : 'required'; ?>><br><br>

    Updated By:
    <input type="text" name="updated_by"
        value="<?php echo htmlspecialchars($edit['updated_by'] ?? ''); ?>"><br><br>

    <button type="submit" name="save">
        <?php echo $edit ? 'Update Student' : 'Add Student'; ?>
    </button>
</form>

<hr>

<h3>Student Records</h3>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Rank</th>
    <th>Status</th>
    <th>Image</th>
    <th>Created By</th>
    <th>Updated By</th>
    <th>Created At</th>
    <th>Updated At</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo $row['rank']; ?></td>
    <td><?php echo htmlspecialchars($row['status']); ?></td>
    <td>
        <img src="<?php echo htmlspecialchars($folder . $row['image']); ?>"
             width="50" height="50">
    </td>
    <td><?php echo htmlspecialchars($row['created_by']); ?></td>
    <td><?php echo htmlspecialchars($row['updated_by'] ?? ''); ?></td>
    <td><?php echo $row['created_at']; ?></td>
    <td><?php echo $row['updated_at']; ?></td>
    <td>
        <a href="?edit=<?php echo $row['id']; ?>">Edit</a> |
        <a href="?delete=<?php echo $row['id']; ?>"
           onclick="return confirm('Delete this record?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
