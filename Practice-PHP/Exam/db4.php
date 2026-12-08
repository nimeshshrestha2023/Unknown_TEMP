<?php
error_reporting(E_ERROR);

try{
    $conn = new mysqli('localhost','root','nimesh123@??','examDB');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ".$conn->connect_error);
    }

    // inserting data 
    $sql = "insert into examTable(ExamID,ExamName) values(102,'MERN_STACK')";

    //executing query
    $conn->query($sql);

    // confirming the inserted value
    if($conn->affected_rows == 1){
        echo "Data inserted success: ";
    }else{
        throw new Exception("Error in data insertion: ".$conn->error);
    }

}catch(Exception $ex){
    die($ex->getMessage());
}

?>
