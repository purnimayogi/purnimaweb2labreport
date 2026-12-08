
<form method="post">
    Roll: <input name="roll" required><br>
    Name: <input name="name" required><br>
    Course: <input name="course" required><br>

    <select name="action">
        <option value="add">Add</option>
        <option value="display">Display</option>
        <option value="search">Search</option>
        <option value="update">Update</option>
        <option value="delete">Delete</option>
    </select>
    <input type="submit" name="submit" value="Submit">
</form>

<?php
$file = "student.csv";

if (isset($_POST['submit'])) {
    $roll = $_POST['roll'];
    $name = $_POST['name'];
    $course = $_POST['course'];
    $action = $_POST['action'];

    $data = file_exists($file) ? file($file) : [];

    if ($action == "add") {
        $f = fopen($file, "a");
        fputcsv($f, [$roll, $name, $course]);
        fclose($f);
        echo "Record added successfully.";
    }

    elseif ($action == "display") {
        foreach ($data as $row) {
            echo htmlspecialchars($row) . "<br>";
        }
    }

    elseif ($action == "search") {
        $found = false;
        foreach ($data as $row) {
            $r = str_getcsv($row);
            if ($r[0] == $roll) {
                echo htmlspecialchars($row);
                $found = true;
            }
        }
        if (!$found) echo "Record not found.";
    }

    elseif ($action == "update") {
        $out = "";
        foreach ($data as $row) {
            $r = str_getcsv($row);
            if ($r[0] == $roll) {
                $row = implode(",", [$roll, $name, $course]) . "\n";
            }
            $out .= $row;
        }
        file_put_contents($file, $out);
        echo "Record updated.";
    }

    elseif ($action == "delete") {
        $out = "";
        foreach ($data as $row) {
            $r = str_getcsv($row);
            if ($r[0] != $roll) $out .= $row;
        }
        file_put_contents($file, $out);
        echo "Record deleted.";
    }
}
?>
