
<?php
class BankAccount {
    public $name;

    function __construct($name) {
        $this->name = $name;
        echo "Account created for $name <br>";
    }

    function __destruct() {
        echo "Account closed for $this->name";
    }
}

$a = new BankAccount("Ram");
?>
