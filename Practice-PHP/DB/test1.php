<?php
error_reporting(E_ERROR);
try{
    $conn = new mysqli('localhost','root','nimesh123@??','merodb');
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ".$conn->connect_error);
    }

    $id = "";
    $name = "";
    $address = "";
    $error = [];
    $success = "";

    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])){
        $id = trim($_POST['id'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if($id == ''){
            $error['id'] = "ID is empty: ";
        }

        if($name == ''){
            $error['name'] = "Name field is empty: ";
        }elseif(!preg_match('/^[a-zA-Z ]{2,}$/',$name)){
            $error['name'] = "Invalid name: ";
        }

        if($address == ''){
            $error['address'] = "Empty address field: ";
        }

        if(empty($error)){

        $stmp = $conn->prepare("insert into merotable(id, name, address) values(?,?,?)");

        $stmp->bind_param("iss",$id,$name,$address);
        if($stmp->execute()){
            $success = "Data submitted success: ";
            $id = "";
            $name = "";
            $address = "";
        }else{
            throw new Exception("Data insertion failed: ".$stmp->error);
        }
        $stmp->close();
        }


    }

}catch(Exception $ex){
    die($ex->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php if(!empty($success)):  ?>
        <p style="color:green;"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>
    
    <form action="#" method="post">
        ID:<input type="text" name="id" value="<?php echo $id ?? '' ?>">
        <span><?php echo $error['id'] ?? ''?></span>
        <br><br>
        Name:<input type="text" name="name" value="<?php echo $name ?? ''?>">
        <span><?php echo $error['name'] ?? '' ?></span>
        <br><br>
        Address:<input type="text" name="address" value="<?php echo $address ?? '' ?>">
        <span><?php echo $error['address'] ?? '' ?></span>
        <br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
</body>
</html>