<!-- 49. Write a PHP program to upload a profile image. Allow only PNG and JPEG/JPG files
and restrict the maximum file size to 500 KB. -->
<?php
$message = "";

if (isset($_POST['upload'])) {
    $file = $_FILES['image'];
    $allowed = ["png", "jpg", "jpeg"];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($file['error'] !== 0) {
        $message = "Image upload failed!";
    } elseif (!in_array($extension, $allowed)) {
        $message = "Only PNG, JPG and JPEG files are allowed!";
    } elseif ($file['size'] > 500 * 1024) {
        $message = "Image size must not exceed 500 KB!";
    } else {
        $folder = "profile_images/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $filename = uniqid() . "." . $extension;

        if (move_uploaded_file($file['tmp_name'], $folder . $filename)) {
            $message = "Profile image uploaded successfully!";
        } else {
            $message = "Unable to upload image!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Upload Profile Image</h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="image"
               accept=".png,.jpg,.jpeg" required>
        <button type="submit" name="upload">Upload Image</button>
    </form>

    <p><?php echo htmlspecialchars($message); ?></p>
</body>
</html>
