
<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed");
}

$sql = "SELECT * FROM student_marks";
$result = mysqli_query($conn, $sql);

echo "<h2 align='center'>Student Mark Sheet</h2>";

echo "<table border='1' cellpadding='8' align='center'>";

echo "<tr>
<th>Roll No</th>
<th>Name</th>
<th>PHP</th>
<th>DBMS</th>
<th>OS</th>
<th>WEB</th>
<th>Total</th>
<th>Percentage</th>
<th>Grade</th>
</tr>";

while ($row = mysqli_fetch_assoc($result)) {

    $marks = [
        $row['php'],
        $row['dbms'],
        $row['os'],
        $row['web']
    ];

    $total = array_sum($marks);
    $percentage = ($total / 400) * 100;

    if ($percentage >= 80)
        $grade = "A";
    elseif ($percentage >= 70)
        $grade = "B";
    elseif ($percentage >= 60)
        $grade = "C";
    elseif ($percentage >= 40)
        $grade = "D";
    else
        $grade = "Fail";

    echo "<tr>";

    echo "<td>".$row['rollno']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['php']."</td>";
    echo "<td>".$row['dbms']."</td>";
    echo "<td>".$row['os']."</td>";
    echo "<td>".$row['web']."</td>";
    echo "<td>".$total."</td>";
    echo "<td>".$percentage."%</td>";
    echo "<td>".$grade."</td>";

    echo "</tr>";
}

echo "</table>";

mysqli_close($conn);
?>
