<?php
error_reporting(E_ERROR);
try{
    $conn = new mysqli('localhost','root','nimesh123@??','passdb');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ");
    }else{
        echo "DB connection success: ";
    }
    
    // inserting data
    $sql = "insert into passtable(STD_ID,STD_NAME,STD_EMAIL) values(102,'Ram','ram@example.com')";
    
    // execute the query
    $conn->query($sql);

    // check for insert confirmation
    if($conn->affected_rows == 1){
        echo "Record inserted successfully: ";
    }else{
        throw new Exception("Error on data creation: ");
    }
}catch(Exception $ex){
    die($ex->getMessage());
}

?>


