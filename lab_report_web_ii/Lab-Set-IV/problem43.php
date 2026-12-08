<!-- 43. Write a PHP program using try, catch, throw, and finally to handle invalid user input. -->
<!DOCTYPE html>
<html>
<body>

<h2>Age Validation</h2>

<form method="POST">
    Enter Age:
    <input type="number" name="age" required>
    <input type="submit" name="submit" value="Check">
</form>

<?php
if (isset($_POST['submit'])) {
    try {
        $age = filter_var($_POST['age'], FILTER_VALIDATE_INT);

        if ($age === false || $age < 1 || $age > 120) {
            throw new Exception("Invalid age entered!");
        }

        echo "Valid Age: $age<br>";

    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "<br>";

    } finally {
        echo "execution success";
    }
}
?>

</body>
</html>
