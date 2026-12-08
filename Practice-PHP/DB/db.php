<?php
error_reporting(E_ERROR);

try{
    $conn = new mysqli('localhost','root','nimesh123@??');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ");
    }else{
        echo "Database connection success: ";
    }


}catch(Exception $ex){
    die($ex->getMessage());
}

?>