<?php 
error_reporting(E_ERROR);

try{
    $conn = new mysqli('localhost','root','nimesh123@??','merodb');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ");
    }

    // creating the table
    $sql = "create table if not exists merotable(
    ID int not null primary key,
    Name varchar(30) not null,
    Email varchar(40) not null,
    CREiATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    if($conn->query($sql)){
        echo "Table creation success: ";
    }else{
        throw new Exception("Table creation failed: ");
    }

}catch(Exception $ex){
    die($ex->getMessage());
}

?>