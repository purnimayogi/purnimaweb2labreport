
<form method="post">
    First string: <input name="s1" required><br>
    Second string: <input name="s2" required><br>
    Substring: <input name="sub" required><br>
    Email: <input type="email" name="email" required><br>
    <input type="submit" name="submit" value="Process">
</form>

<?php
if (isset($_POST['submit'])) {
    $s1 = $_POST['s1'];
    $s2 = $_POST['s2'];
    $sub = $_POST['sub'];
    $email = $_POST['email'];

    echo "Comparison: " . strcmp($s1, $s2) . "<br>";

    $pos = strpos($s1, $sub);
    echo "Substring position: " .
        ($pos === false ? "Not found" : $pos) . "<br>";

    echo "Extracted substring: " . substr($s1, 0, 5) . "<br>";

    $parts = explode("@", $email);
    echo "Username: " . $parts[0] . "<br>";
    echo "Domain: " . $parts[1];
}
?>
