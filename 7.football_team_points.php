<!DOCTYPE html>
<html>
<body>

<form method="post" action="">
    Wins: <input type="number" name="wins" min="0" required><br><br>
    Draws: <input type="number" name="draws" min="0" required><br><br>
    Losses: <input type="number" name="losses" min="0" required><br><br>

    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if (isset($_POST['submit'])) {
    $w = (int) $_POST['wins'];
    $d = (int) $_POST['draws'];
    $l = (int) $_POST['losses'];

    if ($w < 0 || $d < 0 || $l < 0) {
        echo "Negative values are not allowed.";
    } else {
        $games = $w + $d + $l;
        $points = ($w * 3) + $d;

        echo "Total games: " . $games . "<br>";
        echo "Total points: " . $points;
    }
}
?>

</body>
</html>