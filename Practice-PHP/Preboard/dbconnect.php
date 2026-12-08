<?php
error_reporting(E_ERROR);
try{
    $conn = new mysqli("localhost","root","nimesh123@??");
    if($conn->connect_errno != 0){
        throw new Exception("Database connnection failed: ".$conn->connect_error);
    }else{
        echo "Database connection success: ";
    }

}catch(Exception $ex){
    die($ex->getMessage());
}


?>