<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h2>Array and looping with HTML</h2>
    <?php
    $subjects = ['OS','DCCN','DBMS','WEBII','ECO','ACCOUNT'];

    // Displaying using foreach loop
    echo "<ul>";
    foreach($subjects as $subject){
        echo '<li>'. $subject . '</li>';
    }
    echo "</ul>";

    // Displaying using for loop
    echo "<ol>";
    for($i=0;$i<count($subjects);$i++){
        echo '<li>'.$subjects[$i] . '</li>';
    }

    // Displaying using for loop in a table
    echo "<table border=1>";
    echo "<tr>";
    echo "<th>S.N</th>";
    echo "<th>Subjects</th>";
    echo "</tr>";

    for($i=0;$i<count($subjects);$i++){
        echo "<tr>";
        echo '<td>'. $i+1 . '</td>';
        echo '<td>'. $subjects[$i] . '</td>';
        echo '</tr>';
    }
    echo "</table>";

    // Displaying using foreach loop in a table
    echo "<table border=1>";
    echo "<tr>";
    echo "<th>S.N</th>";
    echo "<th>Subjects</th>";
    echo "</tr>";

    foreach($subjects as $index => $subjectname){
        echo '<tr>';
        echo '<td>' . $index + 1 . '</td>';
        echo '<td>' . $subjectname . '</td>';
        echo '</tr>';
    }
    echo "</table>";

    // For associative array
    $subject_with_code = ['IT201' => 'OS', 'IT202' => 'DBMS', 'IT203' => 'DCCN', 'IT204' => 'WEBII'];    
    
    echo "<ol>";
    foreach($subject_with_code as $code => $subjectt){
        echo '<li>' . $code . ' : ' . $subjectt . '</li>'; 
    }
    echo "</ol>";

    // Inserting in a table using foreach loop
    echo "<table border=1>";
    echo "<tr>";
    echo "<th>Code</th>";
    echo "<th>Subjects</th>";
    echo "</tr>";

    foreach($subject_with_code as $code => $subname){
        echo '<tr>';
        echo '<td>' . $code . '</td>';
        echo '<td>' . $subname . '</td>';
        echo '</tr>';
    }
    echo '</table';

    // Multidimensional Array
    $students = [
        [20,'Ram','KTM','BIM 4th'],
        [23,'Ramesh','BTM','BIM 2th'],
        [19,'Hari','PKR','BIM 6th'],
    ];

    echo "<table border=1>";
    echo "<tr>";
    echo "<th>Roll</th>";
    echo "<th>Name</th>";
    echo "<th>Address</th>";
    echo "<th>Semester</th>";
    echo "</tr>";

    // displaying using for loop
    for($i=0;$i<count($students);$i++){
        echo "<tr>";
        echo '<td>' . $students[$i][0] . '</td>';
        echo '<td>' . $students[$i][1] . '</td>';
        echo '<td>' . $students[$i][2] . '</td>';
        echo '<td>' . $students[$i][3] . '</td>';
    }
    echo "</table>";  
    ?>
    
</body>
</html>