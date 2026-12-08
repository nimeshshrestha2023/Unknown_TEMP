<!-- 13. Write a PHP program that accepts an array and an index and returns the value stored at
the specified index. -->
<!DOCTYPE html>
<html>
<head>
    <title>Access Array Element</title>
</head>
<body>

    <h2>Get Array Element Using Index</h2>
    <form method="POST">
        Enter Index:
        <input type="number" name="index" min="0" step="1" required>
        <button type="submit" name="submit">
            Get Value
        </button>
    </form>

    <?php
    // Creating an indexed array
    $fruits = ["Apple", "Banana", "Mango", "Orange", "Grapes"];

    if (isset($_POST['submit'])) {
        $index = (int) $_POST['index'];
        // Checking whether the index exists
        if (array_key_exists($index, $fruits)) {
            echo "<h3>Value Found!</h3>";
            echo "Value at index $index: " . $fruits[$index];
        } else {

            echo "<h3>Invalid Index!</h3>";
            echo "No value exists at index $index.";
        }

    }

    ?>

</body>
</html>
