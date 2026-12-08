<?php
error_reporting(E_ERROR);

try{
    $conn = new mysqli('localhost','root','nimesh123@??','examDB');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ".$conn->connect_error);
    }

    // deleting the data
    $sql = "delete from examTable where ExamID=101";

    // executing the query
    $conn->query($sql);

    // check for the confirmation
    if($conn->affected_rows == 1){
        echo "Data deleted success: ";
    }else{
        throw new Exception("Data deletion failed: ".$conn->error);
    }

}catch(Exception $ex){
    die($ex->getMessage());
}

?>