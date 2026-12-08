<!-- Write a PHP program that accepts a student's Name, Age, and Class from an HTML form and stores the data in an associative array. Display the array using print_r(). -->

<?php

if($_SERVER['REQUEST_METHOD'] == "POST"){
    if(isset($_POST['btn'])){
        $name = $_POST['name'];
        $age = $_POST['age'];
        $class = $_POST['class'];

        $student = array(
            "Name: " => $name,
            "Age: " => $age,
            "Class:" => $class
        );

        echo "<pre>";
        print_r($student);
        echo "</pre>";
    }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 0;
        }
    </style>
</head>
<body>

    <form action="#" method="post">
        <label for="name">Name: </label>
        <input type="text" name="name">
        <br><br>
        <label for="age">Age: </label>
        <input type="text" name="age">
        <br><br>
        <label for="class">Class: </label>
        <input type="text" name="class">
        <br><br><br>
        <input type="submit" value="Send" name="btn">
    </form>

    
</body>
</html>