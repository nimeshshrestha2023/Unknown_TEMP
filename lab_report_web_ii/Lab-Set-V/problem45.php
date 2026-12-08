<!-- 45. Write a PHP program to demonstrate different file-handling operations using a text file.
The program should:
• Check whether a file exists.
• Open the file using fopen().
• Write data using fwrite().
• Read data using fread() or fgets().
• Close the file using fclose().
• Rename the file using rename().
• Display file permissions using fileperms().
• Change file permissions using chmod().
• Display appropriate success or error messages. -->


<?php
$file = "student.txt";
$newFile = "records.txt";

// Check file existence
if (!file_exists($file)) {
    $handle = fopen($file, "w");

    if ($handle) {
        fwrite($handle, "Name: Ram\nCourse: BIM\nMarks: 85");
        fclose($handle);
        echo "File created and data written.<br>";
    }
}

// Read file
$handle = fopen($file, "r");

if ($handle) {
    echo "<h3>File Content:</h3>";
    echo nl2br(fread($handle, filesize($file)));
    fclose($handle);
    echo "<br>File closed successfully.<br>";
}

// Display permissions
echo "File Permissions: " .
     substr(sprintf('%o', fileperms($file)), -4) . "<br>";

// Change permissions
if (chmod($file, 0644)) {
    echo "File permissions changed successfully.<br>";
}

// Rename file
if (rename($file, $newFile)) {
    echo "File renamed successfully.";
} else {
    echo "Unable to rename file.";
}
?>
