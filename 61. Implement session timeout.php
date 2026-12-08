//dashboard.php 

<?php
session_start();

// Set session timeout to 60 seconds
$timeout = 60;

// Check whether user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Check session inactivity
if (isset($_SESSION['last_activity'])) {
    $inactive = time() - $_SESSION['last_activity'];

    if ($inactive > $timeout) {
        session_unset();
        session_destroy();

        header("Location: login.php");
        exit();
    }
}

// Update last activity time
$_SESSION['last_activity'] = time();

echo "Welcome to Dashboard, " . htmlspecialchars($_SESSION['username']);
echo "<br>Session is active.";
?>
