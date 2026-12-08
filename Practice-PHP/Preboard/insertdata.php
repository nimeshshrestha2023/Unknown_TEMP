<?php
error_reporting(E_ERROR);
try{
    $conn = new mysqli("localhost","root","nimesh123@??","preboarddb");
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ".$conn->connect_error);
    }

    // inserting the data into the database
    $sql = "insert into preboard(id,name) values(3,'nimesh')";

    // quering the connection
    $conn->query($sql);

    // check for insert confirmation
    if($conn-> affected_rows == 1){
        echo "Data insertion success: ";
    }else{
        throw new Exception("Data insertion failed: ".$conn->error);
    }

}catch(Exception $ex){
    die($ex->getMessage());
}

?>