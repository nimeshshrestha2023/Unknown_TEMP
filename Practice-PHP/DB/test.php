<?php
error_reporting(E_ERROR);

try {
    $conn = new mysqli('localhost', 'root', 'nimesh123@??', 'merodb');

    if ($conn->connect_errno != 0) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }

    $id = "";
    $name = "";
    $email = "";
    $success = "";
    $error = [];

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send'])) {

        $id = trim($_POST['ID'] ?? '');
        $name = trim($_POST['Name'] ?? '');
        $email = trim($_POST['Email'] ?? '');

        // ID validation
        if ($id == '') {
            $error['ID'] = "ID is empty.";
        } elseif (!filter_var($id, FILTER_VALIDATE_INT)) {
            $error['ID'] = "Please enter a valid ID.";
        }

        // Name validation
        if ($name == '') {
            $error['Name'] = "Please, enter the name.";
        } elseif (!preg_match('/^[a-zA-Z ]{2,}$/', $name)) {
            $error['Name'] = "Please, enter a valid name.";
        }

        // Email validation
        if ($email == '') {
            $error['Email'] = "Please, enter the email.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error['Email'] = "Please, enter a valid email.";
        }

        // Insert only if there are no errors
        if(empty($error)) {

            $stmt = $conn->prepare(
                "INSERT INTO merotable (ID, Name, Email) VALUES (?, ?, ?)"
            );

            $stmt->bind_param("iss", $id, $name, $email);

            if ($stmt->execute()) {
                $success = "Data insertion successful.";
                
                // Clear form after successful insertion
                $id = "";
                $name = "";
                $email = "";
            } else {
                throw new Exception("Data insertion failed: " . $stmt->error);
            }

            $stmt->close();
        }
    }

} catch (Exception $ex) {
    die($ex->getMessage());
}


$result = $conn->query("SELECT ID, Name, Email FROM merotable");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete'])) {

    $delete_id = $_POST['delete_id'] ?? '';

    if ($delete_id != '') {

        $stmt = $conn->prepare("DELETE FROM merotable WHERE ID = ?");
        $stmt->bind_param("i", $delete_id);

        if ($stmt->execute()) {
            $success = "Record deleted successfully.";
        } else {
            $error['delete'] = "Failed to delete record.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Data</title>
</head>

<body>

    <table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>

        <tr>
            <td><?php echo htmlspecialchars($row['ID']); ?></td>
            <td><?php echo htmlspecialchars($row['Name']); ?></td>
            <td><?php echo htmlspecialchars($row['Email']); ?></td>

            <td>
                <form method="post"
                      onsubmit="return confirm('Are you sure you want to delete this record?');">

                    <input type="hidden"
                           name="delete_id"
                           value="<?php echo $row['ID']; ?>">

                    <button type="submit" name="delete">
                        Delete
                    </button>

                </form>
            </td>
        </tr>

    <?php endwhile; ?>

</table>

    <?php if ($success != ''): ?>
        <p><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>

    <form action="" method="post">

        Id:
        <input type="text" name="ID"
               value="<?php echo htmlspecialchars($id); ?>">

        <span>
            <?php echo $error['ID'] ?? ''; ?>
        </span>

        <br><br>

        Name:
        <input type="text" name="Name"
               value="<?php echo htmlspecialchars($name); ?>">

        <span>
            <?php echo $error['Name'] ?? ''; ?>
        </span>

        <br><br>

        Email:
        <input type="text" name="Email"
               value="<?php echo htmlspecialchars($email); ?>">

        <span>
            <?php echo $error['Email'] ?? ''; ?>
        </span>

        <br><br>

        <input type="submit" name="send" value="Submit">

    </form>

</body>

</html>