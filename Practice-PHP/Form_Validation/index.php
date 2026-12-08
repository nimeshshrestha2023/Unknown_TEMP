<?php 
error_reporting(E_ERROR);
try{
    $conn = new mysqli("localhost","root","nimesh123@??","formvalidation");
    if($conn->connect_errno != 0){
        throw new Exception("Database connection failed: ".$conn->connect_error);
    }
    echo "Database connection success: \n";

    $error = [];
    $success = "";
    $username = "";
    $email = "";
    $password = "";
    $cpassword = "";

    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sendBtn'])){
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $password = trim($_POST['password']);
        $cpassword = trim($_POST['cpassword']);

        if($username == ""){
            $error['username'] = "Username field is empty: Please enter the value: ";
        }elseif(!preg_match('/^[a-zA-Z0-9 ]{2,}$/',$username)){
            $error['username'] = "Invalid username: ";
        }

        if($email == ""){
            $error['email'] = "Email field is empty: Please enter the value: ";
        }elseif(!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',$email)){
            $error['email'] = "Invalid email: ";
        }

        if($phone == ""){
            $error['phone'] = "Phone field is empty: Please enter the value: ";
        }elseif(!preg_match('/^(?:\+977[- ]?)?(?:97|98)\d{8}$/',$phone)){
            $error['phone'] = "Invalid phone: ";
        }

        if($password == ""){
            $error['password'] = "Password field is empty: Please enter the value: ";
        }elseif(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[a-zA-Z\d!@#$%^&*]{8,}$/',$password)){
            $error['password'] = "Invalid password: ";
        }

        if($cpassword == ""){
            $error['cpassword'] = "Field is empty: ";
        }elseif($cpassword != $password){
            $error['cpassword'] = "Password do not match: ";
        }


            // inserting into the db
            if(empty($error)){
            $success = "Form submitted success: ";

            // hash password before storing in db
            $passwordHash = password_hash($password,PASSWORD_DEFAULT);
            $stmt = $conn->prepare("insert into registration_table(username,email,phone,password) values(?,?,?,?)");
            $stmt->bind_param("ssss",$username,$email,$phone,$passwordHash);
            if($stmt->execute()){
                echo "Data insertion success: ";
            }else{
                throw new Exception("Data insertion failed: ".$conn->error);
            }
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
    <style>
        *{
            margin: 0;
            padding: 0;
        }
        h2{
            text-align: center;
            font-size: 34px;
            font-family: arial;
        }
        fieldset{
            padding: 10px;
            width: 50%;
            margin: auto;
        }

        form{
            padding: 10px;

        }

        label{
            width: 30%;
            display: inline-block;
        }

        .input-layout{
            padding: 10px 0;
        }

        input{
            width: 65%;
            padding: 10px;
        }

        input[type="submit"]{
        width: 100%;
        }
    </style>
</head>
<body>
    <?php  if(!empty($success)): ?>
        <p style="color:green;"><?php echo htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <div id="register">
        <h2>Register Form</h2>
        <fieldset>
            <legend>Personal Information</legend>
            <form action="#" method="post">
                <div class="input-layout">
                    <label for="username">Username: </label>
                    <input type="text" name="username" value="<?php echo $username ?? '' ?>">
                    <span style="color:red;"><?php echo $error['username'] ?? '' ?></span>
                </div>

                <div class="input-layout">
                    <label for="email">Email: </label>
                    <input type="text" name="email" value="<?php echo $email ?? '' ?>">
                    <span style="color:red;"><?php echo $error['email'] ?? '' ?></span>
                </div>

                <div class="input-layout">
                    <label for="phone">Phone: </label>
                    <input type="tel" name="phone" value="<?php echo $phone ?? '' ?>">
                    <span style="color:red;"><?php echo $error['phone'] ?? '' ?></span>
                </div>

                <div class="input-layout">
                    <label for="password">Password: </label>
                    <input type="password" name="password" value="<?php echo $password ?? '' ?>">
                    <span style="color:red;"><?php echo $error['password'] ?? '' ?></span>
                </div>

                <div class="input-layout">
                    <label for="cpassword">Confirm Password: </label>
                    <input type="password" name="cpassword" value="<?php echo $cpassword ?? '' ?>">
                    <span style="color:red;"><?php echo $error['cpassword'] ?? '' ?></span>
                </div>

                <div class="input-layout">
                    <input type="submit" name="sendBtn" value="Register">
                </div>
            </form>
        </fieldset>
    </div>
    
</body>
</html>