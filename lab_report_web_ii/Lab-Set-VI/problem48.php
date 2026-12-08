<!-- 48. Write a PHP program to upload a CV. Allow only PDF and DOC/DOCX files and
restrict the maximum file size to 1 MB. Validate the uploaded file before storing it on the
server. -->
<?php
$message = "";

if (isset($_POST['upload'])) {
    $file = $_FILES['cv'];
    $allowed = ["pdf", "doc", "docx"];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($file['error'] !== 0) {
        $message = "File upload failed!";
    } elseif (!in_array($extension, $allowed)) {
        $message = "Only PDF, DOC and DOCX files are allowed!";
    } elseif ($file['size'] > 1024 * 1024) {
        $message = "File size must not exceed 1 MB!";
    } else {
        $folder = "uploads/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $filename = uniqid() . "." . $extension;

        if (move_uploaded_file($file['tmp_name'], $folder . $filename)) {
            $message = "CV uploaded successfully!";
        } else {
            $message = "Unable to upload CV!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Upload Your CV</h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="cv" accept=".pdf,.doc,.docx" required>
        <button type="submit" name="upload">Upload CV</button>
    </form>

    <p><?php echo htmlspecialchars($message); ?></p>
</body>
</html>
