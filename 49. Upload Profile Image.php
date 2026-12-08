
<form method="post" enctype="multipart/form-data">
    Upload Image:
    <input type="file" name="image" required>
    <input type="submit" name="submit" value="Upload">
</form>

<?php
if (isset($_POST['submit'])) {
    $file = $_FILES['image'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ["png", "jpg", "jpeg"];

    if ($file['size'] > 512000) {
        echo "Image must be below 500 KB.";
    }
    elseif (!in_array($ext, $allowed)) {
        echo "Only PNG and JPG images allowed.";
    }
    elseif (getimagesize($file['tmp_name']) == false) {
        echo "Invalid image file.";
    }
    else {
        if (!is_dir("images"))
            mkdir("images");

        $name = time() . "." . $ext;

        if (move_uploaded_file(
            $file['tmp_name'], "images/" . $name
        ))
            echo "Image uploaded successfully.";
        else
            echo "Upload failed.";
    }
}
?>
