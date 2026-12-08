<?php
$arr = [40, 10, 30, 20];

echo "Original array: ";
print_r($arr);

echo "<br>Total elements: ";
echo count($arr);

echo "<br>Search 30: ";
var_dump(in_array(30, $arr));

echo "<br>Index of 30: ";
echo array_search(30, $arr);

sort($arr);
echo "<br>Ascending order: ";
print_r($arr);

rsort($arr);
echo "<br>Descending order: ";
print_r($arr);

array_push($arr, 50);
echo "<br>After adding 50: ";
print_r($arr);

array_pop($arr);
echo "<br>After removing last element: ";
print_r($arr);

echo "<br>Sum: ";
echo array_sum($arr);

echo "<br>Reversed array: ";
print_r(array_reverse($arr));
?>
