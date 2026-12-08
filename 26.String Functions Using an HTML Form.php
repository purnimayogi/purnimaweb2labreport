
<form method="post">
    Enter sentence:
    <input type="text" name="sentence" required>
    <br>
    Word to search:
    <input type="text" name="search" required>
    <br>
    Replacement word:
    <input type="text" name="replace" required>
    <br>
    <input type="submit" name="submit" value="Process">
</form>

<?php
if (isset($_POST['submit'])) {
    $s = $_POST['sentence'];
    $word = $_POST['search'];
    $new = $_POST['replace'];

    echo "Characters: " . strlen($s) . "<br>";
    echo "Words: " . str_word_count($s) . "<br>";
    echo "Uppercase: " . strtoupper($s) . "<br>";
    echo "Lowercase: " . strtolower($s) . "<br>";
    echo "Reversed: " . strrev($s) . "<br>";
    echo "Trimmed: " . trim($s) . "<br>";

    $pos = strpos($s, $word);
    echo "Position: " .
        ($pos === false ? "Not found" : $pos) . "<br>";

    echo "Replaced: " .
        str_replace($word, $new, $s);
}
?>
