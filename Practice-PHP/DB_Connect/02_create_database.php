<?php
error_reporting(E_ERROR);
try {
    $connection = new mysqli('localhost','root','nimesh123@??');
    if ($connection->connect_errno != 0) {
        throw new Exception('Database connection error');
    }
    $sql = "create database if not exists newdb";
    if ($connection->query($sql)) {
        echo "Database created successfully";
    } else {
        throw new Exception('Database creation error');
    }
} catch (Exception $ex) {
    die($ex->getMessage());
    
}
?>