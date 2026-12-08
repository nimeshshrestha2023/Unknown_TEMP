<!-- 40. Write a PHP program to demonstrate inheritance using a base Person class and derived
Student and Teacher classes. -->
<?php
// Base class
class Person {
    public $name;
    public $age;

    function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    function display() {
        echo "Name: $this->name<br>";
        echo "Age: $this->age<br>";
    }
}

// Derived Student class
class Student extends Person {
    public $course;

    function __construct($name, $age, $course) {
        parent::__construct($name, $age);
        $this->course = $course;
    }

    function showStudent() {
        $this->display();
        echo "Course: $this->course<br>";
    }
}

// Derived Teacher class
class Teacher extends Person {
    public $subject;

    function __construct($name, $age, $subject) {
        parent::__construct($name, $age);
        $this->subject = $subject;
    }

    function showTeacher() {
        $this->display();
        echo "Subject: $this->subject<br>";
    }
}

// Create objects
$student = new Student("Ram", 21, "BIM");
$teacher = new Teacher("Hari", 35, "PHP");

// Display information
echo "<h3>Student Information</h3>";
$student->showStudent();

echo "<h3>Teacher Information</h3>";
$teacher->showTeacher();
?>
