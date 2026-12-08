
<?php
$marks = [
    "Ram" => 75,
    "Sita" => 90,
    "Hari" => 65,
    "Gita" => 85
];

echo "Keys: ";
print_r(array_keys($marks));

echo "<br>Values: ";
print_r(array_values($marks));

echo "<br>Search Sita: ";
var_dump(array_key_exists("Sita", $marks));

$a = $marks;
ksort($a);
echo "<br>Name ascending: ";
print_r($a);

$a = $marks;
krsort($a);
echo "<br>Name descending: ";
print_r($a);

$a = $marks;
asort($a);
echo "<br>Marks ascending: ";
print_r($a);

$a = $marks;
arsort($a);
echo "<br>Marks descending: ";
print_r($a);
?>
