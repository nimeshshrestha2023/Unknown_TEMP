<?php

if (isset($_POST['submit'])) {

    $fileName = $_FILES['myfile']['name'];
    $fileTmpName = $_FILES['myfile']['tmp_name'];
    $fileSize = $_FILES['myfile']['size'];
    $fileError = $_FILES['myfile']['error'];

    if ($fileError === 0) {

        $uploadFolder = "uploads/";

        // Create folder if it doesn't exist
        if (!is_dir($uploadFolder)) {
            mkdir($uploadFolder, 0777, true);
        }

        $destination = $uploadFolder . basename($fileName);

        if (move_uploaded_file($fileTmpName, $destination)) {
            echo "File uploaded successfully!";
        } else {
            echo "Failed to upload file.";
        }

    } else {
        echo "Error uploading file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form action="#" method="post" enctype="multipart/form-data">
        <input type="file" name="myfile">
        <br>
        <button type="submit" name="submit">Submit</button>
    </form>
    
</body>
</html>