
<form method="post">
    Enter age:
    <input type="number" name="age" required>
    <input type="submit" name="submit" value="Check">
</form>

<?php
if (isset($_POST['submit'])) {
    $age = $_POST['age'];

    try {
        if ($age < 18) {
            throw new Exception("You are under 18.");
        }

        echo "You are eligible.";
    }
    catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
    finally {
        echo "<br>Program completed.";
    }
}
?>
