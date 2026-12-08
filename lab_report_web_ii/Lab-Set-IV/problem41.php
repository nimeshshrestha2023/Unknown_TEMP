<!-- 41. Write a PHP program demonstrating an abstract class and an interface. Implement the
abstract methods and interface methods in appropriate child classes. -->
<?php
// Abstract class
abstract class Animal {
    abstract function sound();
}

// Interface
interface Pet {
    function eat();
}

// Child class
class Dog extends Animal implements Pet {

    function sound() {
        echo "Dog barks.<br>";
    }

    function eat() {
        echo "Dog eats food.<br>";
    }
}

// Create object
$dog = new Dog();

// Call methods
$dog->sound();
$dog->eat();
?>
