
<?php
$file = "data.txt";

if (file_exists($file)) {
    echo "File already exists.<br>";
} else {
    echo "File does not exist.<br>";
}

$f = fopen($file, "w");
fwrite($f, "Hello PHP File Handling");
fclose($f);

echo "Data written successfully.<br>";

$f = fopen($file, "r");
echo "File content: " . fread($f, filesize($file));
fclose($f);

echo "<br>Permissions: " . substr(sprintf("%o", fileperms($file)), -4);

chmod($file, 0644);
echo "<br>Permission changed successfully.";

if (rename($file, "newdata.txt")) {
    echo "<br>File renamed successfully.";
} else {
    echo "<br>Rename failed.";
}
?>
