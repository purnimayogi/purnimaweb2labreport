
<?php
class Person {
    public $name;
    public $age;

    function display() {
        echo "Name: $this->name <br>";
        echo "Age: $this->age <br>";
    }
}

class Student extends Person {
    public $course;

    function showStudent() {
        $this->display();
        echo "Course: $this->course <br>";
    }
}

class Teacher extends Person {
    public $subject;

    function showTeacher() {
        $this->display();
        echo "Subject: $this->subject <br>";
    }
}

$s = new Student();
$s->name = "Ram";
$s->age = 20;
$s->course = "BIM";
$s->showStudent();

echo "<hr>";

$t = new Teacher();
$t->name = "Hari";
$t->age = 35;
$t->subject = "PHP";
$t->showTeacher();
?>
