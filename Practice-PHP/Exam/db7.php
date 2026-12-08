<?php
error_reporting(E_ERROR);

try{
    $conn = new mysqli('localhost','root','nimesh123@??','examDB');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ".$conn->connect_error);
    }

    // retrieving the data
    $sql = "select * from examTable";

    $result = $conn->query($sql);
    $data = [];

    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            array_push($data,$row);
        }
    }else{
        echo "Data not found: ";
    }

    // Displaying the data
    foreach($data as $row){
        echo "Exam ID: ".$row['ExamID']."<br>";
        echo "Exam Name: ".$row['ExamName']."<br>";
        echo "Created At: ".$row['CREATED_AT']."<br>";

    }

}catch(Exception $ex){
    die($ex->getMessage());
}

?>