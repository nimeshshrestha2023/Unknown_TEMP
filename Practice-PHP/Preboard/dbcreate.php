<?php
error_reporting(E_ERROR);
try{
    $conn = new mysqli("localhost","root","nimesh123@??");
    if($conn->connect_errno != 0){
        throw new Exception("Datbase connection failed: ".$conn->connect_error);
    }

    // creating the db
    $sql = "create database if not exists preboarddb";

    // querying
    if($conn->query($sql)){
        echo "Datbase creation success: ";
    }else{
        throw new Exception("Database creation failed: ".$conn->error);
    }

}catch(Exception $ex){
    die($ex->getMessage());
}


?>