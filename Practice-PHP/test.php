<?php
$error = [];
$success = "";

$name = "";
$phone = "";
$email = "";
$password = "";

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])){
    $name = trim($_POST['name']?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $cpassword = trim($_POST['cpassword'] ?? '');

    // validating name
    if($name === ''){
        $error['name'] = "Please enter the full name: ";
    }elseif(!preg_match('/^[a-zA-Z ]{2,}$/',$name)){
        $error['name'] = "Must be of atleast two letters.";
    }

    // validating the phone
    if($phone === ''){
        $error['phone'] = "Please, Enter the phone number: ";
    }elseif(!preg_match('/^(?:\+977[\s-]?)?(?:00977[\s-]?)?(?:98|97|96|91)\d{8}$/',$phone)){
        $error['phone'] = "Invalid Phone number: ";
    }

    // validating the email
    if($email === ''){
        $error['email'] = "Please, Enter the email: ";
    }elseif(!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',$email)){
        $error['email'] = "Invalid Email!";
    }

    // validating the password
    if($password === ''){
        $error['password'] = "Please, Enter the password: ";
    }elseif(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/',$password)){
        $error['password'] = "Password must contains atleast one lowercase, uppercase, digits & special symbol of 8 digits.";
    }

    if($cpassword != $password){
        $error['cpassword'] = "Password do not match!";
    }

    // if no errors
    if(empty($error)){
        $success = "Form submited successfully: ";
    }

}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
     <style>
        *{
            margin: 0;
            padding: 0;
        }
        #register{
            margin: 20px 100px;
        }
        h2{
            text-align: center;
            font-size: 38px;
            font-family: arial;
        }

        fieldset{
            padding: 10px;
        }
        legend{
            font-size: 14px;
            font-weight: bold;
            font-family: arial;
        }

        form{
            padding: 20px;
        }
        .input-layout{
            padding: 10px 0;
        }
        label{
            font-family: arial;
            font-size: 16px;
            width: 30%;
            display: inline-block;
        }

        input{
            width: 65%;
            padding: 10px;
        }
        input[type="radio"]{
            width: auto;
            padding: 0;
            margin-right: 5px;
            cursor: pointer;
        }
        input[type="radio"] + label{
            display: inline;
            width: auto;
            margin-right: 20px;
            font-weight: normal;
            cursor: pointer;
        }
        input[type="submit"]{
            width: 100%;
        }
        input:hover{
            border-color: blue;
        }


     </style>
</head>
<body>

    <!-- if no errors  -->
     <?php if(!empty($success)): ?>
     <p style="color:green; position: relative; top: 520px; left: 42%; font-size: 18px;"><?php echo htmlspecialchars($success); ?></p>
     <?php endif; ?>

    <div id="register">
        <h2>Registration Form</h2>
        <fieldset>
            <legend>Personal Information</legend>
            <form action="#" method="post">
                <div class="input-layout">
                    <label for="name">Full Name: </label>
                    <input type="text" name="name" value="<?php echo $name ?? '' ?>">
                    <span style="position: relative; top:10px; left: 30%; color: red;"><?php echo $error['name'] ?? '' ?></span>
                </div>

                <div class="input-layout">
                    <label for="phone">Phone: </label>
                    <input type="text" name="phone" value="<?php echo $phone ?? '' ?>">
                    <span style="position: relative; top:10px; left: 30%; color: red;"><?php echo $error['phone'] ?? '' ?></span>
                </div>

                <div class="input-layout">
                    <label for="email">Email: </label>
                    <input type="text" name="email" value="<?php echo $email ?? ''?>">
                    <span style="position: relative; top:10px; left: 30%; color: red;"><?php echo $error['email'] ?? '' ?></span>
                </div>

                <div class="input-layout">
                    <label for="password">Password: </label>
                    <input type="text" name="password" value="<?php echo $password ?? '' ?>">
                    <span style="position: relative; top:10px; left: 30%; color: red;"><?php echo $error['password'] ?? '' ?></span>
                </div>

                <div class="input-layout">
                    <label for="cpassword">Confirm Password: </label>
                    <input type="text" name="cpassword" value="<?php echo $cpassword ?? '' ?>">
                    <span style="position: relative; top:10px; left: 30%; color: red;"><?php echo $error['cpassword'] ?? '' ?></span>
                </div>

                <div class="input-layout">
                    <label for="gender">Gender: </label>
                    <input type="radio" id="male" name="gender" value="male">
                    <label for="male">Male</label>
                    <input type="radio" id="female" name="gender" value="female">
                    <label for="female">Female</label>
                    <span></span>
                </div>

                <div class="input-layout">
                    <input type="submit" value="Register" name="register">
                </div>
            </form>
        </fieldset>
    </div>
    
</body>
</html>