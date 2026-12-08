<?php
error_reporting(E_ERROR);

try{
    $conn = new mysqli('localhost','root','nimesh123@??');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ".$conn->connect_error);
    }

    // creating database
    $sql = "create database if not exists meroDB";

    // query
    if($conn->query($sql)){
        echo "Database creation success: ";
    }else{
        throw new Exception("Database creation failed: ");
    }

}catch(Exception $ex){
    die($ex->getMessage());
}


?>