<!-- 37. Write a PHP program to create a student class with properties for roll number, name,
course, and marks. Create an object and display the student's information. -->
<?php
class Student {
    public $roll;
    public $name;
    public $course;
    public $marks;

    function display() {
        echo "Roll Number: " . $this->roll . "<br>";
        echo "Name: " . $this->name . "<br>";
        echo "Course: " . $this->course . "<br>";
        echo "Marks: " . $this->marks;
    }
}

// Create an object
$student = new Student();

// Assign values
$student->roll = 101;
$student->name = "Ram Bahadur";
$student->course = "BIM";
$student->marks = 85;

// Display information
$student->display();
?>
