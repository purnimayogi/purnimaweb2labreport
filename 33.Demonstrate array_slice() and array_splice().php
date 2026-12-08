
<?php
$a = ["Ram", "Sita", "Hari", "Gita", "Mohan",
      "Rita", "Kiran", "Nabin", "Suman", "Bikash"];

echo "Original: ";
print_r($a);

echo "<br>Selected students: ";
print_r(array_slice($a, 2, 3));

$b = $a;
array_splice($b, 2, 2);
echo "<br>After removing 2 elements: ";
print_r($b);

$b = $a;
array_splice($b, 2, 2, ["Amit", "Anita"]);
echo "<br>After replacing elements: ";
print_r($b);
?>
