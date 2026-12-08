<?php
$students = [
    [
        "name" => "Ram",
        "roll" => 1,
        "marks" => [
            "English" => 80,
            "Math" => 75,
            "Computer" => 90
        ]
    ],
    [
        "name" => "Sita",
        "roll" => 2,
        "marks" => [
            "English" => 65,
            "Math" => 70,
            "Computer" => 85
        ]
    ]
];

echo "<table border='1' cellpadding='8'>";
echo "<tr>
        <th>Name</th>
        <th>Roll</th>
        <th>English</th>
        <th>Math</th>
        <th>Computer</th>
        <th>Total</th>
        <th>Percentage</th>
        <th>Result</th>
      </tr>";

foreach ($students as $student) {
    $marks = $student['marks'];
    $total = array_sum($marks);
    $percentage = $total / count($marks);
    $result = "Pass";

    foreach ($marks as $mark) {
        if ($mark < 40) {
            $result = "Fail";
        }
    }

    echo "<tr>";
    echo "<td>" . $student['name'] . "</td>";
    echo "<td>" . $student['roll'] . "</td>";

    foreach ($marks as $mark) {
        echo "<td>" . $mark . "</td>";
    }

    echo "<td>" . $total . "</td>";
    echo "<td>" . $percentage . "%</td>";
    echo "<td>" . $result . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
