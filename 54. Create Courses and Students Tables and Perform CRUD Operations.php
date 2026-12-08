
<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed");
}

// Add record
if (isset($_POST['add'])) {
    $table = $_POST['table'];

    if ($table == "courses") {
        $title = $_POST['title'];
        $duration = $_POST['duration'];
        $status = $_POST['status'];

        $sql = "INSERT INTO courses (title, duration, status)
                VALUES ('$title', '$duration', '$status')";
    }
    else {
        $name = $_POST['name'];
        $course = $_POST['course_id'];
        $fee = $_POST['fee'];
        $roll = $_POST['rollno'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $dob = $_POST['dob'];
        $status = $_POST['status'];

        $sql = "INSERT INTO students
        (name, course_id, fee, rollno, phone, address, dob, status)
        VALUES
        ('$name', '$course', '$fee', '$roll',
         '$phone', '$address', '$dob', '$status')";
    }

    if (mysqli_query($conn, $sql))
        echo "Record added successfully.<br>";
}

// Update course
if (isset($_POST['update_course'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $duration = $_POST['duration'];

    $sql = "UPDATE courses SET
            title='$title', duration='$duration'
            WHERE id='$id'";

    mysqli_query($conn, $sql);
    echo "Course updated.<br>";
}

// Update student
if (isset($_POST['update_student'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $fee = $_POST['fee'];

    $sql = "UPDATE students SET
            name='$name', fee='$fee'
            WHERE id='$id'";

    mysqli_query($conn, $sql);
    echo "Student updated.<br>";
}

// Delete course
if (isset($_GET['delete_course'])) {
    $id = $_GET['delete_course'];

    if (mysqli_query($conn,
        "DELETE FROM courses WHERE id='$id'"))
        echo "Course deleted.";
    else
        echo "Cannot delete course with existing students.";
}

// Delete student
if (isset($_GET['delete_student'])) {
    $id = $_GET['delete_student'];

    mysqli_query($conn,
        "DELETE FROM students WHERE id='$id'");

    echo "Student deleted.";
}
?>

<h3>Add Record</h3>

<form method="post">
    Select Table:
    <select name="table">
        <option value="courses">Courses</option>
        <option value="students">Students</option>
    </select><br>

    Name / Title:
    <input name="name" placeholder="Student name"><br>

    Course Title:
    <input name="title"><br>

    Duration:
    <input name="duration"><br>

    Course ID:
    <input type="number" name="course_id"><br>

    Fee:
    <input type="number" name="fee"><br>

    Roll No:
    <input name="rollno"><br>

    Phone:
    <input name="phone"><br>

    Address:
    <input name="address"><br>

    DOB:
    <input type="date" name="dob"><br>

    Status:
    <select name="status">
        <option>Active</option>
        <option>Inactive</option>
    </select><br>

    <input type="submit" name="add" value="Add Record">
</form>

<h3>Courses List</h3>

<?php
$result = mysqli_query($conn, "SELECT * FROM courses");

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id']." - ".$row['title']." - ";
    echo $row['duration']." ";
    echo "<a href='?delete_course=".$row['id']."'>Delete</a><br>";
}
?>

<h3>Students List</h3>

<?php
$sql = "SELECT students.*, courses.title
        FROM students
        LEFT JOIN courses
        ON students.course_id = courses.id";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id']." - ".$row['name']." - ";
    echo $row['title']." - ".$row['fee']." ";
    echo "<a href='?delete_student=".$row['id']."'>Delete</a><br>";
}

mysqli_close($conn);
?>
