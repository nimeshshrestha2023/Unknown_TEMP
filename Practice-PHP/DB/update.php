<?php
error_reporting(E_ERROR);

try{
    $conn = new mysqli('localhost','root','nimesh123@??','merodb');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ");
    }

    $sql = "update merotable set Name='Ganesh' where id=102";

    $conn->query($sql);

    if($conn->affected_rows == 1){
        echo "Data updation success: ";
    }else{
        throw new Exception("Data updation failed: ");
    }

}catch(Exception $ex){
    die($ex->getMessage());
}


?>