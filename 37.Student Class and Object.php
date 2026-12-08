
<?php
class Student {
    public $roll;
    public $name;
    public $course;
    public $marks;

    function display() {
        echo "Roll: $this->roll <br>";
        echo "Name: $this->name <br>";
        echo "Course: $this->course <br>";
        echo "Marks: $this->marks";
    }
}

$s = new Student();
$s->roll = 1;
$s->name = "Ram";
$s->course = "BIM";
$s->marks = 85;

$s->display();
?>
