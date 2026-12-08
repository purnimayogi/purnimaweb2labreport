
<form method="post">
    Sentence: <input name="sentence" required><br>
    Search word: <input name="search" required><br>
    Replace word: <input name="replace" required><br>
    Student name: <input name="name" required><br>
    Marks (comma separated):
    <input name="marks" placeholder="70,80,90" required><br>
    <input type="submit" name="submit" value="Process">
</form>

<?php
if (isset($_POST['submit'])) {
    $s = $_POST['sentence'];
    $word = $_POST['search'];
    $new = $_POST['replace'];

    echo "<h3>String Operations</h3>";
    echo "Characters: ".strlen($s)."<br>";
    echo "Words: ".str_word_count($s)."<br>";
    echo "Uppercase: ".strtoupper($s)."<br>";
    echo "Lowercase: ".strtolower($s)."<br>";
    echo "Reversed: ".strrev($s)."<br>";

    $pos = strpos($s, $word);
    echo "Search position: ".
        ($pos === false ? "Not found" : $pos)."<br>";

    echo "Replaced: ".str_replace($word, $new, $s)."<br>";

    echo "<h3>Student Operations</h3>";
    $name = trim($_POST['name']);
    $marks = array_map('intval',
        explode(',', $_POST['marks']));

    echo "Student: ".htmlspecialchars($name)."<br>";
    echo "Number of students: ".count($marks)."<br>";
    echo "Total marks: ".array_sum($marks)."<br>";
    echo "Average marks: ".
        array_sum($marks)/count($marks)."<br>";

    sort($marks);
    echo "Sorted marks: ";
    print_r($marks);

    array_push($marks, 95);
    echo "<br>After adding marks: ";
    print_r($marks);

    array_pop($marks);
    echo "<br>After removing last marks: ";
    print_r($marks);

    echo "<br>Search for 80: ";
    var_dump(in_array(80, $marks));
}
?>
