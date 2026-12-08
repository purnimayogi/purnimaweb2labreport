
<form method="post">
    Enter sentence:
    <input type="text" name="sentence" required>
    <input type="submit" name="submit" value="Count">
</form>

<?php
if (isset($_POST['submit'])) {
    $s = strtolower(trim($_POST['sentence']));
    $words = preg_split('/\s+/', $s);

    $frequency = array_count_values($words);

    echo "Total words: " . count($words) . "<br>";

    foreach ($frequency as $word => $count) {
        echo $word . " = " . $count . "<br>";
    }
}
?>
