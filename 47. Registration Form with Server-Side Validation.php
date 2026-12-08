
<?php
$name = $address = $username = $email = "";
$password = $website = $phone = $gender = $course = "";
$error = [];

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $website = trim($_POST['website']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'] ?? "";
    $course = $_POST['course'] ?? "";

    if (!preg_match("/^[A-Za-z ]+$/", $name))
        $error[] = "Invalid name.";

    if (empty($address))
        $error[] = "Address is required.";

    if (!preg_match("/^[A-Za-z0-9_]{4,}$/", $username))
        $error[] = "Username must be 4 characters.";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $error[] = "Invalid email.";

    if (strlen($password) < 6)
        $error[] = "Password must be 6 characters.";

    if (!filter_var($website, FILTER_VALIDATE_URL))
        $error[] = "Invalid website.";

    if (!preg_match("/^[0-9]{10}$/", $phone))
        $error[] = "Phone must be 10 digits.";

    if (empty($gender))
        $error[] = "Select gender.";

    if (empty($course))
        $error[] = "Select course.";

    if (empty($error))
        echo "Registration successful!";
    else
        foreach ($error as $e)
            echo $e . "<br>";
}
?>

<form method="post">
    Name: <input name="name" required><br>
    Address: <input name="address" required><br>
    Username: <input name="username" required><br>
    Email: <input name="email" required><br>
    Password: <input type="password" name="password" required><br>
    Website: <input name="website" required><br>
    Phone: <input name="phone" required><br>

    Gender:
    <input type="radio" name="gender" value="Male">Male
    <input type="radio" name="gender" value="Female">Female
    <br>

    Course:
    <select name="course">
        <option value="">Select</option>
        <option>BIM</option>
        <option>BIT</option>
        <option>BBA</option>
    </select>
    <br>

    <input type="submit" name="submit" value="Register">
</form>
