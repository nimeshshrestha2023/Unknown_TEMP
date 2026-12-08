<?php 
error_reporting(E_ERROR);

try{
    $conn = new mysqli("localhost","root","nimesh123@??","preboarddb");
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ".$conn->connect_error);
    }

    // retriving the data
    $sql = "select * from preboard";
    $result = $conn->query($sql);
    $data = [];
    if($result->num_rows > 0){
        while($row=$result->fetch_assoc()){
            array_push($data,$row);
        }
    }else{
        throw new Exception("Data not found: ".$conn->error);
    }
    echo "<pre>";
    print_r($data);
    echo "</pre>";

}catch(Exception $ex){
    die($ex->getMessage());
}

?>