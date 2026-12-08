
<?php
$students = [
    ["roll"=>1, "name"=>"ram sharma", "course"=>"BIM", "marks"=>75],
    ["roll"=>2, "name"=>"sita thapa", "course"=>"BIM", "marks"=>90],
    ["roll"=>3, "name"=>"hari kc", "course"=>"BIT", "marks"=>65],
    ["roll"=>4, "name"=>"gita rai", "course"=>"BIM", "marks"=>85],
    ["roll"=>5, "name"=>"mohan basnet", "course"=>"BIT", "marks"=>80]
];

foreach ($students as &$s) {
    $s['name'] = ucwords(strtolower($s['name']));
}
unset($s);

// Search by roll number
$search = 3;
foreach ($students as $s) {
    if ($s['roll'] == $search) {
        echo "Found: " . $s['name'] . "<br>";
    }
}

// Sort by marks in descending order
usort($students, function($a, $b) {
    return $b['marks'] <=> $a['marks'];
});

$marks = array_column($students, 'marks');
echo "Average marks: " . array_sum($marks) / count($marks);

echo "<table border='1' cellpadding='6'>";
echo "<tr><th>Roll</th><th>Name</th>
<th>Course</th><th>Marks</th></tr>";

foreach ($students as $s) {
    echo "<tr>";
    echo "<td>".$s['roll']."</td>";
    echo "<td>".$s['name']."</td>";
    echo "<td>".$s['course']."</td>";
    echo "<td>".$s['marks']."</td>";
    echo "</tr>";
}
echo "</table>";
?>
