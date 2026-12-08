<?php 
error_reporting(E_ERROR);
try{
    $conn = new mysqli("localhost","root","nimesh123@??","preboarddb");
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ".$conn->connect_error);
    }

    // deleting the data
    $sql = "delete from preboard where id=3";

    // querying the connection
    $conn->query($sql);

    // check for the delete confirmation
    if($conn->affected_rows == 1){
        echo "Data deletion success: ";
    }else{
        throw new Exception("Data deletion failed: ".$conn->error);    
    }

}catch(Exception $ex){
    die($ex->getMessage());
}


?>