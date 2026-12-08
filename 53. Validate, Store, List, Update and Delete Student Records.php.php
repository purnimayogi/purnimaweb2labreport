
<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed");
}

if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $rank = $_POST['rank'];
    $status = $_POST['status'];

    if ($name == "" || !is_numeric($rank) || $rank < 1) {
        echo "Invalid input.";
    }
    else {
        $sql = "INSERT INTO students
        (name, rank, status, created_by)
        VALUES ('$name', '$rank', '$status', 'Admin')";

        if (mysqli_query($conn, $sql))
            echo "Student added successfully.";
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $rank = $_POST['rank'];
    $status = $_POST['status'];

    $sql = "UPDATE students SET
    name='$name', rank='$rank', status='$status',
    updated_by='Admin' WHERE id='$id'";

    mysqli_query($conn, $sql);
    echo "Record updated.";
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    mysqli_query($conn,
        "DELETE FROM students WHERE id='$id'");

    echo "Record deleted.";
}
?>

<h3>Add Student</h3>

<form method="post">
    Name: <input name="name" required><br>
    Rank: <input type="number" name="rank" required><br>

    Status:
    <select name="status">
        <option>Active</option>
        <option>Inactive</option>
    </select><br>

    <input type="submit" name="add" value="Add Student">
</form>

<h3>Student Records</h3>

<?php
$result = mysqli_query($conn, "SELECT * FROM students");

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>ID</th><th>Name</th><th>Rank</th>
<th>Status</th><th>Action</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['rank']."</td>";
    echo "<td>".$row['status']."</td>";
    echo "<td><a href='?delete=".$row['id']."'>Delete</a></td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($conn);
?>
