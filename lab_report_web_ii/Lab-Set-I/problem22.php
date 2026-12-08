<!-- 22. Write a PHP program to calculate simple interest by accepting the principal amount, rate
of interest, and time through an HTML form. Display the calculated simple interest and
total amount. -->
<!DOCTYPE html>
<html>
<head>
    <title>Simple Interest Calculator</title>
</head>
<body>
    <h2>Simple Interest Calculator</h2>
    <form method="POST">
        Enter Principal Amount:
        <input type="number" name="principal"
               step="any" min="0" required>
        <br><br>
        Enter Rate of Interest (%):
        <input type="number" name="rate"
               step="any" min="0" required>
        <br><br>
        Enter Time (in years):
        <input type="number" name="time"
               step="any" min="0" required>
        <br><br>
        <button type="submit" name="submit">
            Calculate Interest
        </button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        // Accepting values from the form
        $principal = (float) $_POST['principal'];
        $rate = (float) $_POST['rate'];
        $time = (float) $_POST['time'];

        // Calculating simple interest
        $si = ($principal * $rate * $time) / 100;

        // Calculating total amount
        $totalAmount = $principal + $si;
        // Displaying results
        echo "Principal Amount: " . $principal . "<br>";
        echo "Rate of Interest: " . $rate . "%<br>";
        echo "Time: " . $time . " years<br>";
        echo "Simple Interest: " . number_format($si, 2) . "<br>";
        echo "Total Amount: " . number_format($totalAmount, 2);

    }
    ?>

</body>
</html>
