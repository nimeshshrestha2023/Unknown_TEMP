<?php
error_reporting(E_ERROR);

try{
    $conn = new mysqli('localhost','root','nimesh123@??','passdb');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ");
    }

    // creating a table
    $sql = "create table if not exists passtable(
    STD_ID int unsigned primary key,
    STD_NAME varchar(30) not null,
    STD_EMAIL varchar(40) not null,
    CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    // Execute query
    if($conn->query($sql)){
        echo "Table creation success: ";
    }else{
        throw new Exception("Table creation failed: ");
    }
}catch(Exception $ex){
    die($ex->getMessage());
}

?>