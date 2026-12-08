<?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(isset($_POST['btn'])){
        $dccn = $_POST['dccn'];
        $os = $_POST['os'];
        $webii = $_POST['webii'];
        $accounting = $_POST['account'];
        $economic = $_POST['economic'];
        $dbms = $_POST['dbms'];

        $total = $dccn + $os + $webii + $accounting + $economic + $dbms;
        $percentage = ($total / 400) * 100;

        if($dccn >= 34 && $os >= 34 && $webii >= 34 && $accounting >= 34 && $economic >= 34 && $dbms >= 34){
            echo "<h2> You are Passed !</h2>";
        }  else{
            echo "<h2> You are failed! Better Next Time!</h2>";
        }

        echo ($dccn >= 34) ? "Passed in DCCN with score $dccn"."<br>" : "Failed in DCCN with score $dccn"."<br>";
        echo ($os >= 34) ? "Passed in os with score $os"."<br>" : "Failed in os with score $os"."<br>";
        echo ($webii >= 34) ? "Passed in webii with score $webii"."<br>" : "Failed in webii with score $webii"."<br>";
        echo ($accounting >= 34) ? "Passed in accounting with score $accounting"."<br>" : "Failed in accounting with score $accounting"."<br>";
        echo ($economic >= 34) ? "Passed in economic with score $economic"."<br>" : "Failed in economic with score $economic"."<br>";
        echo ($dbms >= 34) ? "Passed in Dbms with score $dbms"."<br>" : "Failed in Dbms with score $dbms"."<br>";

        echo "Total marks: ".$total."<br>";
        echo "Percentage: ".$percentage."<br>";


       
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
        body{
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 100px;
            padding: 100px 0;
        }

        label{
            width: 25%;
            display: inline-block;
        }
        input{
            width: 70%;
        }
    </style>
</head>
<body>

    <form action="#" method="post">
        <label for="dccn">Data Communication and Computer Network: </label>
        <input type="number" name="dccn">
        <br><br>
        <label for="os">Operating System: </label>
        <input type="number" name="os">
        <br><br>
        <label for="webii">Web Technology II: </label>
        <input type="number" name="webii">
        <br><br>
        <label for="account">Cost Accounting: </label>
        <input type="number" name="account">
        <br><br>
        <label for="economic">Economic: </label>
        <input type="number" name="economic">
        <br><br>
        <label for="dbms">Database Management System: </label>
        <input type="number" name="dbms">
        <br><br><br>
        <input type="submit" value="Calculate" name="btn">
    </form>
    
</body>
</html>