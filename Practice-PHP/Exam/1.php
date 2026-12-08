<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Associative Array with table</h2>
    <?php
    $record = array(
        "Ram" => array("Age" => 20, "Grade" => "A"),
        "Hari" => array("Age" => 23, "Grade" => "B"),
        "Gopal" => array("Age" => 34, "Grade" => "A")
    );

    echo "<table border=1 cellpadding=20>";
    echo "<tr>";
    echo "<th>Name</th>";
    echo "<th>Age</th>";
    echo "<th>Grade</th>";
    echo "</tr>";

    foreach($record as $name => $details){
        echo "<tr>";
        echo "<td>$name</td>";
        echo "<td>". $details["Age"]. "</td>";
        echo "<td>". $details["Grade"]. "</td>";
        echo "</tr>";
    }

    echo "</table>";

    ?>
    
</body>
</html>