<!DOCTYPE html>
<html>
<body>

<form method="post" action="">
    Principal:
    <input type="number" name="p" min="0" step="any" required><br><br>

    Rate:
    <input type="number" name="r" min="0" step="any" required><br><br>

    Time (years):
    <input type="number" name="t" min="0" step="any" required><br><br>

    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if (isset($_POST['submit'])) {
    $p = (float) $_POST['p'];
    $r = (float) $_POST['r'];
    $t = (float) $_POST['t'];

    if ($p < 0 || $r < 0 || $t < 0) {
        echo "Negative values are not allowed.";
    } else {
        $si = ($p * $r * $t) / 100;
        $amount = $p + $si;

        echo "Simple Interest = " . $si . "<br>";
        echo "Total Amount = " . $amount;
    }
}
?>

</body>
</html>
