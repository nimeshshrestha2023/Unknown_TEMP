<?php
error_reporting[E_ERROR];

try{
    $conn = new mysqli('localhost','root','nimesh123@??','passdb');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ");
    }

    // updating the data
    $sql = "update passtable set STD_NAME='Shyam' where STD_ID=101";

    // execute query
    $conn->query($sql);

    // check for the record confirmation
    if($conn->affected_rows == 1){
        echo "Record updated success: ";
    }else{
        throw new Exception("Record update failed: ");
    }

}catch(Exception $ex){
    die($er->getMessage());
}
?>