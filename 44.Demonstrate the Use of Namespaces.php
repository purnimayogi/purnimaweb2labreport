
<?php
namespace College {
    class Student {
        function display() {
            echo "College Student <br>";
        }
    }
}

namespace School {
    class Student {
        function display() {
            echo "School Student <br>";
        }
    }
}

namespace {
    $c = new \College\Student();
    $c->display();

    $s = new \School\Student();
    $s->display();
}
?>
