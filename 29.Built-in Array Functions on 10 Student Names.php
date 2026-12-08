
<?php
$a = ["Ram", "Sita", "Hari", "Gita", "Mohan",
      "Rita", "Kiran", "Nabin", "Suman", "Ram"];

echo "Original: ";
print_r($a);

echo "<br>Count: " . count($a);
echo "<br>Search Ram: ";
var_dump(in_array("Ram", $a));

$b = $a;
sort($b);
echo "<br>Ascending: ";
print_r($b);

rsort($b);
echo "<br>Descending: ";
print_r($b);

echo "<br>Reversed: ";
print_r(array_reverse($a));

array_push($a, "Bikash");
echo "<br>After adding: ";
print_r($a);

array_pop($a);
echo "<br>After removing last: ";
print_r($a);

$a = array_unique($a);
echo "<br>After removing duplicates: ";
print_r($a);
?>
