//create_cookie.php
<?php
setcookie("username", "Gehendra", time() + 3600, "/");
echo "Cookie created successfully.";
?>

//display_cookie.php

<?php
if (isset($_COOKIE["username"])) {
    echo "Welcome " . $_COOKIE["username"];
} else {
    echo "Cookie is not available.";
}
?>
