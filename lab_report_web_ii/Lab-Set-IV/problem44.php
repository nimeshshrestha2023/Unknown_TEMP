<?php
namespace School;

// 44. Write a PHP program demonstrating the use of namespaces by creating and accessing
// classes from different namespaces.

class Student {
    function display() {
        echo "This is Student class from School namespace.<br>";
    }
}

namespace College;

class Student {
    function display() {
        echo "This is Student class from College namespace.<br>";
    }
}

// Create objects using namespaces
$student1 = new \School\Student();
$student2 = new \College\Student();

// Call methods
$student1->display();
$student2->display();
?>
