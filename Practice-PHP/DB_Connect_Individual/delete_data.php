<?php

error_reporting[E_ERROR];
try{
    $conn = new mysqli('localhost','root','nimesh123@??','passdb');
    if($conn->connect_errno != 0){
        throw new Exception('Database connection failed: ');
    }

    // deleting the record
    $sql = "delete from passtable where STD_ID=101";

    // execute the query
    $conn->query($sql);

    // check for the record delete confirmation
    if($conn->affected_rows == 1){
        echo "Data deleted success: ";
    }else{
        throw new Exception("Data deletion failed: ");
    }
    
    
}catch(Exception $ex){
    die($ex->getMessage());
}


?>