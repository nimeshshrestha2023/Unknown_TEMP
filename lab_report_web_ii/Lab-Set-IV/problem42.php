<!-- 42. Write a PHP program to demonstrate static properties and static methods. -->
<?php
class Student {
    public static $count = 0;

    function __construct() {
        self::$count++;
    }

    public static function displayCount() {
        echo "Total Students: " . self::$count;
    }
}

// Create objects
$s1 = new Student();
$s2 = new Student();
$s3 = new Student();

// Call static method
Student::displayCount();
?>
