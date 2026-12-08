<?php 
error_reporting(E_ERROR);
try{
    $conn = new mysqli("localhost","root","nimesh123@??","exam");
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ".$conn->connect_error);
    }

    $id = "";
    $name = "";
    $error = [];
    $success = "";

    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])){
        $id = trim($_POST['id'] ?? '');
        $name = trim($_POST['name'] ?? '');

        // validating the id
        if($id == ''){
            $error['id'] = "ID field is empty: ";
        }

        // validating the name field
        if($name == ''){
            $error['name'] = "Name field is empty: ";
        }elseif(!preg_match('/^[a-zA-Z0-9]{3,}$/',$name)){
            $error['name'] = "Name is invalid: ";
        }

        // insert the value no errors
        if(empty($error)){
            $stmt = $conn->prepare("insert into exam(id,name) values(?,?)");
            $stmt->bind_param("is",$id,$name);
            if($stmt->execute()){
                echo "Data insertion success: ";
            }else{
                throw new Exception("Data insertion failed: ");
            }
            $stmt->close();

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

    <?php if(!empty($success)): ?>
        <p><?php echo htmlspecialchars($success) ?></p>
        <?php endif; ?>
     <form action="#" method="post">
        ID:<input type="text" name="id" value="<?php echo $id ?? '' ?>">
        <span><?php echo $error['id'] ?? ''?></span>
        <br><br>
        Name:<input type="text" name="name" value="<?php echo $name ?? ''?>">
        <span><?php echo $error['name'] ?? '' ?></span>
        <br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
    
</body>
</html>