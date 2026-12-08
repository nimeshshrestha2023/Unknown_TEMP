<!-- 39. Write a PHP program to demonstrate public, private, and protected properties and methods. -->
<?php
class Student {
    public $name = "Ram";
    private $marks = 85;
    protected $course = "BIM";

    public function display() {
        echo "Name: " . $this->name . "<br>";
        echo "Marks: " . $this->marks . "<br>";
        echo "Course: " . $this->course . "<br>";
    }
}

// Child class
class Result extends Student {
    public function showCourse() {
        echo "Protected Course: " . $this->course . "<br>";
    }
}

$student = new Student();

echo "Public Name: " . $student->name . "<br><br>";

$student->display();

$result = new Result();
$result->showCourse();
?>
