<?php
error_reporting(E_ERROR);

try{
    $conn = new mysqli('localhost','root','nimesh123@??');
    if($conn->connect_errno != 0){
        throw new Exception('Database connection failed: ');
    }
    echo 'Connection Success: ';

}catch(Exception $ex){
    die($ex->getMessage());
}

?>



<?php
$conn = new mysqli('localhost','root','nimesh123@??');
if($conn->connect_errno != 0){
    die("Database connection failed: ".$conn->connect_error);
}else{
    echo "Database connection success: ";
}

// closing the connection
$conn->close();

?>