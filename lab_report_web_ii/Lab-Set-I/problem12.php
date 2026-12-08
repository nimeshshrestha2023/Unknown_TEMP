<!-- 12. Write a PHP function that accepts an array and a string and returns the index of the
specified string if it exists in the array. -->
<!DOCTYPE html>
<html>
<head>
    <title>Search String in Array</title>
</head>
<body>
    <h2>Search String in Array</h2>
    <form method="POST">
        Enter a string to search:
        <input type="text" name="search" required>

        <button type="submit" name="submit">
            Search
        </button>
    </form>

    <?php
    // Function to search for a string in an array
    function searchString($array, $string) {
        return array_search($string, $array);
    }

    if (isset($_POST['submit'])) {
        $fruits = ["Apple", "Banana", "Mango", "Orange", "Grapes"];
        $search = trim($_POST['search']);
        $index = searchString($fruits, $search);
        echo "<h3>Array Elements:</h3>";
        echo implode(", ", $fruits);
        if ($index !== false) {
            echo "<h3>String Found!</h3>";
            echo "Index: " . $index;
        }
        else {
            echo "<h3>String Not Found!</h3>";
            echo "Index: false";
        }
    }
    ?>
</body>
</html>
