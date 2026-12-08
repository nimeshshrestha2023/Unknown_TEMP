<!-- 14. Write a PHP function that accepts the number of people and calculates the minimum
number of cars required when each car can accommodate a maximum of four passengers
and one driver. -->
<!DOCTYPE html>
<html>
<head>
    <title>Calculate Cars Required</title>
</head>
<body>
    <h2>Minimum Cars Calculator</h2>
    <form method="POST">
        Enter Number of People:
        <input type="number" name="people" min="0" step="1" required>
        <button type="submit" name="submit">
            Calculate
        </button>
    </form>

    <?php
    // Function to calculate minimum cars
    function calculateCars($people) {
        return ceil($people / 5);
    }

    if (isset($_POST['submit'])) {
        $people = (int) $_POST['people'];
        $cars = calculateCars($people);
        echo "<h3>Total People: $people</h3>";
        echo "Minimum Cars Required: " . $cars;
    }

    ?>

</body>
</html>
