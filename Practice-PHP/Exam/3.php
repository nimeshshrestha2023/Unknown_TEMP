<?php
$error = [];
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    // Validating username
    if(isset($_POST['username']) && !empty($_POST['username']) && trim($_POST['username'])){
        $username = $_POST['username'];
        if(!preg_match('/^[a-zA-Z0-9 ]{2,}$/',$username)){
            $error['username'] = "Enter valid username";
        }
    }else{
        $error['username'] = "Enter the username";
    }

    // validating email
    if(isset($_POST['email']) && !empty($_POST['email']) && trim($_POST['email'])){
        $email = $_POST['email'];
        if(!preg_match('/^[a-zA-Z0-9._+%\-]+@[a-zA-Z._]+\.[a-zA-Z]{2,}$/',$email)){
            $error['email'] = "Enter valid email";
        }
    }else{
        $error['email'] = "Enter the email";
    }

    // validating phone
    if(isset($_POST['phone']) && !empty($_POST['phone']) && trim($_POST['phone'])){
        $phone = $_POST['phone'];
        if(!preg_match('/^((\+977)-(98 | 97 | 96)[0-9]{2,})$/',$phone)){
            $error['phone'] = "Enter valid phone";
        }
    }else{
        $error['phone'] = "Enter the phone";
    }

    // validating address field
    if(isset($_POST['address']) && !empty($_POST['address']) && trim($_POST['address'])){
        $address = $_POST['address'];
        
    }else{
        $error['address'] = "Enter the address";
    }
 
    // validating password
    if(isset($_POST['password']) && !empty($_POST['password']) && trim($_POST['password'])){
        $password = $_POST['password'];
        if(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[a-zA-Z\d!@#$%^&*]{8}$/',$password)){
            $error['password'] = "Enter the valid password";
        }
    }else{
        $error['password'] = "Enter the password";
    }

    // confirming the password
    if(isset($_POST['cpassword']) && !empty($_POST['cpassword']) && trim($_POST['cpassword'])){
        $cpassword = $_POST['cpassword'];
        if($cpassword !== $password){
            $error['cpassword'] = "Password do not match!";
        }
    }else{
        $error['cpassword'] = "Confirm Password field!";
    }

    // validating file upload
    if($_FILES['profile']['error'] == 0){
        if($_FILES['profile']['size'] < 1000000){
            $types = ['image/png','image/jpeg','image/jpg'];
            if(in_array($_FILES['profile']['type'],$types)){
                if(move_uploaded_file($_FILES['profile']['tmp_name'],'images/'. $_FILES['profile']['name'])){
                    echo   "File upload success: ";
                }else{
                    $error['profile'] = "File upload error: ";
                }
            }else{
                $error['profile'] = "File type not allowed";
            }

        }else{
            $error['profile'] = "File size exceed: 100kb allowed";
        }
    }else{
        $error['profile'] = "Please choose a file";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        form{
            padding: 20px;
            margin: 100px 200px;
        }
    </style>
</head>
<body>
    <form action="#" method="post" enctype="multipart/form-data">
        <div class="input-layout">
            <label for="username">Username: </label>
            <input type="text" name="username" value="<?php echo $username ?? '' ?>">
            <span><?php echo $error['username'] ?? '' ?></span>
        </div>

        <div class="input-layout">
            <label for="email">Email: </label>
            <input type="text" name="email" value="<?php echo $email ?? '' ?>">
            <span><?php echo $error['email'] ?? '' ?></span>
        </div>

        <div class="input-layout">
            <label for="phone">Phone: </label>
            <input type="tel" name="phone" value="<?php echo $phone ??'' ?>">
            <span><?php echo $error['phone'] ?? ''?></span>
        </div>

        <div class="input-layout">
            <label for="username">Address: </label>
            <input type="text" name="address" value="<?php echo $address ?? '' ?>">
            <span><?php echo $error['address'] ?? '' ?></span>
        </div>

        <div class="input-layout">
            <label for="password">Password: </label>
            <input type="password" name="password" value="<?php echo $password ?? '' ?>">
            <span><?php echo $error['password'] ?? '' ?></span>
        </div>

        <div class="input-layout">
            <label for="cpassword">Confirm Password: </label>
            <input type="password" name="cpassword" value="<?php echo $cpassword ?? '' ?>">
            <span><?php echo $error['cpassword'] ?? '' ?></span>
        </div>

        <div class="input-layout">
            <label for="profile">Profile Image: </label>
            <input type="file" name="profile">
            <span><?php echo $error['profile']?? '' ?></span>
        </div>

        <div class="input-layout">
            <input type="submit" name="sendBTN" value="SEND">
        </div>
        
        

    </form>
    
</body>
</html>



