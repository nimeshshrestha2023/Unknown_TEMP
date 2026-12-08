<!-- 52. Write a PHP program to establish a connection between PHP and MySQL and display an
appropriate message indicating whether the connection was successful. -->
<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "registration_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Database connected successfully!";

$conn->close();
?>
