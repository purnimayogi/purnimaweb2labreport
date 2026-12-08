//login.php
<?php
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "12345") {
        $_SESSION['username'] = $username;

        setcookie("username", $username, time() + 3600, "/");

        header("Location: dashboard.php");
        exit();
    } else {
        echo "Invalid username or password.";
    }
}
?>

<form method="post">
    Username:
    <input type="text" name="username" required><br><br>

    Password:
    <input type="password" name="password" required><br><br>

    <input type="submit" name="login" value="Login">
</form>

//dashboard.php

<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

echo "Welcome to Dashboard, " . htmlspecialchars($_SESSION['username']);
?>

<br>
<a href="logout.php">Logout</a>

//logout.php

<?php
session_start();

session_unset();
session_destroy();

setcookie("username", "", time() - 3600, "/");

header("Location: login.php");
exit();
?>
