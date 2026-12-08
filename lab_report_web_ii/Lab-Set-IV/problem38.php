<!-- 38. Write a PHP program to demonstrate constructors and destructors using a suitable real-
world class. -->
<?php
class Car {
    public $brand;

    // Constructor
    function __construct($brand) {
        $this->brand = $brand;
        echo "Car object created.<br>";
    }

    // Display car information
    function display() {
        echo "Car Brand: " . $this->brand . "<br>";
    }

    // Destructor
    function __destruct() {
        echo "Car object destroyed.";
    }
}

// Create object
$car = new Car("Toyota");

// Display information
$car->display();
?>
