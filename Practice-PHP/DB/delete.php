<?php
error_reporting(E_ERROR);

try{
    $conn = new mysqli('localhost','root','nimesh123@??','merodb');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ");
    }

    $sql = "delete from merotable where id=103";

    $conn->query($sql);

    // confirm
    if($conn->affected_rows == 1){
        echo "Data deletion success: ";
    }else{
        throw new Exception("Data deletion failed: ");
    }

}catch(Exception $ex){
    die($ex->getMessage());
}

?>