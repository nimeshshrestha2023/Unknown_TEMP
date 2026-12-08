<?php 
error_reporting(E_ERROR);

try{
    $conn = new mysqli('localhost','root','nimesh123@??','merodb');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ");
    }

    // inserting the data
    $sql = "insert into merotable(ID, Name, Email) values
    (103,'Ramesh','rameshhinfotech@gmail.com')";

    // querying 
    $conn->query($sql);

    // confirming 
    if($conn->affected_rows == 1){
        echo "Data insertion success: ";
    }else{
        throw new Exception("Data insertion failed: ");
    }

}catch(Exception $ex){
    die($ex->getMessage());
}


?>