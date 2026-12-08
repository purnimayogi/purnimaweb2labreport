
<form method="post">
    Name: <input name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Sentence: <input name="sentence" required><br>
    <input type="submit" name="submit" value="Process">
</form>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $s = $_POST['sentence'];

    $name2 = ucwords(strtolower(trim($name)));
    $email2 = strtolower(trim($email));
    $s2 = trim($s);

    $clean = strtolower(
        preg_replace('/[^a-z0-9]/i', '', $s2)
    );

    echo "Original name: $name<br>";
    echo "Processed name: $name2<br>";
    echo "Original email: $email<br>";
    echo "Processed email: $email2<br>";
    echo "Original sentence: $s<br>";
    echo "Processed sentence: $s2<br>";
    echo "Word count: " . str_word_count($s2) . "<br>";

    echo "Palindrome: ";
    echo ($clean == strrev($clean)) ? "Yes" : "No";
}
?>
