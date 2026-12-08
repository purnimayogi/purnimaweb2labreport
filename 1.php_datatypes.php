<?php
$name = "Ram";
$age = 20;
$price = 99.5;
$status = true;
$colors = array("Red", "Blue");
$x = NULL;

echo $name . "<br>";
print $age . "<br>";

print_r($colors);
echo "<br>";

var_dump($price);
echo "<br>";

echo gettype($name);
?>