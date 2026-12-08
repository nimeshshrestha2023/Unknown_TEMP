<?php
error_reporting(E_ERROR);
try{
    $conn = new mysqli("localhost","root","nimesh123@??","preboarddb");
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ".$conn->connect_error);
    }

    // updating the data
    $sql = "update preboard set name='ramu' where id=2";

    // querying the connection
    $conn->query($sql);

    // check for the updation confirmation
    if($conn->affected_rows == 1){
        echo "Data updation success: ";
    }else{
        throw new Exception("Data updation failed: ".$conn->error);
    }

}catch(Exception $ex){
    die($ex->getMessage());
}


?>