<?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(isset($_POST['next'])){
        $total = $_POST['total'];

        echo '<form method="post">';
        for($i=1;$i<=$total;$i++){
            echo "<h3> Student no: $i</h3>";
            echo "Name: <input type='text' name='name[]'><br><br>";
            echo "Age: <input type='number' name='age[]'><br><br>";
            echo "Class: <input type='number' name='class[]'><br><br>";
        }

        echo "<input type='submit' name='save' value='Save'>";
        echo "</form>";
    }
}
?>

<?php
if(isset($_POST['save'])){

    $students = array();

    // Using for loop
    // for($i = 0; $i < count($_POST['name']); $i++){

    //     $students[] = array(
    //         "Name" => $_POST['name'][$i],
    //         "Age" => $_POST['age'][$i],
    //         "Class" => $_POST['class'][$i]
    //     );
    // }

        // Using foreach loop
        foreach($_POST['name'] as $index => $name){

        $students[] = array(
            "Name"  => $name,
            "Age"   => $_POST['age'][$index],
            "Class" => $_POST['class'][$index]
        );
    }

    echo "<pre>";
    print_r($students);
    echo "</pre>";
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
            justify-content: center;
            align-items: center;
            padding: 20% 0;
            box-sizing: border-box;
            gap: 100px;
        }
    </style>
</head>
<body>

    <form action="#" method="post">
        <label for="stdno">Number of Students: </label>
        <input type="number" name="total" min="1">
        <br><br>
        <input type="submit" value="Next" name="next">
    </form>
    
</body>
</html>