<?php
error_reporting(E_ERROR);

try{
    $conn = new mysqli('localhost','root','nimesh123@??','examDB');
    if($conn->connect_errno != 0){
        throw new Exception("Database connecion failed: ".$conn->connect_error);
    }

    // creating table
    $sql = "create table if not exists examTable(
    ExamID int unsigned primary key,
    ExamName varchar(30) not null,
    CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    // execute the query
    if($conn->query($sql)){
        echo "Table creation success: ";
    }else{
        throw new Exception("Table creation failed: ".$conn->error);
    }

}catch(Exception $ex){
    die($ex->getMessage());
}

?>