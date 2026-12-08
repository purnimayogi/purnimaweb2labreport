
<?php
$marks = [75, 80, 65, 90, 55, 88, 70, 95, 60, 85];

echo "Marks: ";
print_r($marks);

echo "<br>Total: " . array_sum($marks);
echo "<br>Average: " . array_sum($marks) / count($marks);
echo "<br>Highest: " . max($marks);
echo "<br>Lowest: " . min($marks);
echo "<br>Number of students: " . count($marks);

sort($marks);
echo "<br>Ascending: ";
print_r($marks);

rsort($marks);
echo "<br>Descending: ";
print_r($marks);
?>
