<?php
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])){
    $username = trim($_POST['username'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    $fileName = "data.txt";
    file_put_contents($fileName,"Username: $username | Phone: $phone \n",FILE_APPEND);
    echo "File uploaded success: ";


    // retrieving the data
    $contents = file_get_contents($fileName);
    echo $contents;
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

    <form action="#" method="post">
        Username: <input type="text" name="username">
        Phone: <input type="tel" name="phone">
        <input type="submit" value="Submit" name="submit">
    </form>
    
</body>
</html>