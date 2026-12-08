
<?php
class Demo {
    public $a = 10;
    private $b = 20;
    protected $c = 30;

    public function show() {
        echo "Public: $this->a <br>";
        echo "Private: $this->b <br>";
        echo "Protected: $this->c <br>";
    }

    private function secret() {
        echo "Private method";
    }

    protected function test() {
        echo "Protected method";
    }
}

$obj = new Demo();
echo $obj->a . "<br>";
$obj->show();
?>
