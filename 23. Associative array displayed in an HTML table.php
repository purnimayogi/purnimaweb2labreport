<?php
$info = [
    'name' => 'Ram Bahadur',
    'address' => 'Lalitpur',
    'email' => 'info@ram.com',
    'phone' => 98454545,
    'website' => 'www.ram.com'
];

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Information</th><th>Details</th></tr>";

foreach ($info as $key => $value) {
    echo "<tr>";
    echo "<td>" . ucfirst($key) . "</td>";
    echo "<td>" . htmlspecialchars((string)$value) . "</td>";
    echo "</tr>";
}

echo "</table>";
?>