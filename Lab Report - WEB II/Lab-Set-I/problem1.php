<?php 
/*Write a PHP program to create variables using different PHP data types. Display the
values using echo and print, display array contents using print_r() and var_dump(), and
demonstrate checking the data types of the variables.*/


// Creating variables using different data types
$age = 21;                  // Integer
$price = 250.50;            // Float
$name = "Nimesh";            // String
$isStudent = true;          // Boolean
$subjects = ["PHP", "HTML", "CSS"]; // Array
$address = null;            // NULL

// Displaying values using echo
echo "<h3>Displaying Values using echo</h3>";
echo "Name: " . $name . "<br>";
echo "Age: " . $age . "<br>";
echo "Price: " . $price . "<br>";
echo "Student: " . $isStudent . "<br>";

// Displaying values using print
echo "<h3>Displaying Values using print</h3>";
print "Name: " . $name . "<br>";
print "Age: " . $age . "<br>";

// Displaying array using print_r()
echo "<h3>Array using print_r()</h3>";
echo "<pre>";
print_r($subjects);
echo "</pre>";

// Displaying variables using var_dump()
echo "<h3>Using var_dump()</h3>";
echo "<pre>";
var_dump($age, $price, $name, $isStudent, $subjects, $address);
echo "</pre>";

// Checking data types using gettype()
echo "<h3>Checking Data Types</h3>";
echo "Age: " . gettype($age) . "<br>";
echo "Price: " . gettype($price) . "<br>";
echo "Name: " . gettype($name) . "<br>";
echo "Student: " . gettype($isStudent) . "<br>";
echo "Subjects: " . gettype($subjects) . "<br>";
echo "Address: " . gettype($address) . "<br>";
?>