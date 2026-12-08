<?php 
error_reporting(E_ERROR);
try{
    $conn = new mysqli("localhost","root","nimesh123@??","preboarddb");
    if($conn->connect_errno != 0){
        throw new Exception("Datbase connection failed: ".$conn->connect_error);
    }

    // creating the table 
    $sql = "create table if not exists preboard(
    id int not null primary key,
    name varchar(30) not null, 
    CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP)";

    // querying the connection 
    if($conn->query($sql)){
        echo "Table creation successs: ";
    }else{
        throw new Exception("Table creation failed: ".$conn->error);
    }

}catch(Exception $ex){
    die($ex->getMessage());
}

?>