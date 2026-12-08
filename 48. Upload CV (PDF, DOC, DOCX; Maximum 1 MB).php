
<form method="post" enctype="multipart/form-data">
    Upload CV:
    <input type="file" name="cv" required>
    <input type="submit" name="submit" value="Upload">
</form>

<?php
if (isset($_POST['submit'])) {
    $file = $_FILES['cv'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ["pdf", "doc", "docx"];

    if ($file['size'] > 1048576) {
        echo "File size must be below 1 MB.";
    }
    elseif (!in_array($ext, $allowed)) {
        echo "Only PDF, DOC and DOCX allowed.";
    }
    else {
        if (!is_dir("uploads"))
            mkdir("uploads");

        $name = time() . "." . $ext;

        if (move_uploaded_file(
            $file['tmp_name'], "uploads/" . $name
        ))
            echo "CV uploaded successfully.";
        else
            echo "Upload failed.";
    }
}
?>
