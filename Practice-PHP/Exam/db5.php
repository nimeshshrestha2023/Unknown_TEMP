<?php
error_reporting(E_ERROR);

try{
    $conn = new mysqli('localhost','root','nimesh123@??','examDB');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ".$conn->connect_error);
    }

    // updating data field
    $sql = "update examTable set ExamName='SDC_NEW_Exam' where ExamID=101";

    // executing the query
    $conn->query($sql);

    // check for insert confirmation
    if($conn->affected_rows == 1){
        echo "Data updated successfully: ";
    }else{
        throw new Exception("Data update failed: ".$conn->error);
    }

}catch(Exception $ex){
    die($ex->getMessage());
}


?>