
<?php
$a = ["Ram", "Sita", "Hari", "Gita"];
$b = ["Hari", "Gita", "Mohan", "Rita"];

echo "Class A: ";
print_r($a);

echo "<br>Class B: ";
print_r($b);

echo "<br>Combined: ";
print_r(array_merge($a, $b));

echo "<br>Common students: ";
print_r(array_intersect($a, $b));

echo "<br>Only in Class A: ";
print_r(array_diff($a, $b));
?>
