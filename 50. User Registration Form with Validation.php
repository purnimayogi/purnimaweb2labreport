
<form method="post">
    Username: <input name="username" required><br>
    Email: <input name="email" required><br>
    DOB: <input type="date" name="dob" required><br>
    Phone: <input name="phone" required><br>
    <input type="submit" name="submit" value="Register">
</form>

<?php
if (isset($_POST['submit'])) {
    $u = trim($_POST['username']);
    $e = trim($_POST['email']);
    $d = $_POST['dob'];
    $p = trim($_POST['phone']);

    $error = [];

    if (!preg_match("/^[A-Za-z0-9_]{4,}$/", $u))
        $error[] = "Invalid username.";

    if (!filter_var($e, FILTER_VALIDATE_EMAIL))
        $error[] = "Invalid email.";

    $parts = explode("-", $d);

    if (count($parts) != 3 ||
        !checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0]))
        $error[] = "Invalid date of birth.";

    if (!preg_match("/^[0-9]{10}$/", $p))
        $error[] = "Phone must be 10 digits.";

    if (empty($error)) {
        $f = fopen("users.txt", "a");
        fwrite($f, "$u,$e,$d,$p\n");
        fclose($f);
        echo "Registration successful!";
    }
    else {
        foreach ($error as $x)
            echo $x . "<br>";
    }
}
?>
