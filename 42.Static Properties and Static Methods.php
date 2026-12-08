
<?php
class Counter {
    public static $count = 0;

    static function increase() {
        self::$count++;
    }

    static function display() {
        echo "Count: " . self::$count;
    }
}

Counter::increase();
Counter::increase();
Counter::increase();

Counter::display();
?>
