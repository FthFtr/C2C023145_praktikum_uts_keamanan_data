<?php
$target_dir = __DIR__ . '/uploads/';
@mkdir($target_dir);
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $fn = $_FILES['file']['name'];
    move_uploaded_file($_FILES['file']['tmp_name'], $target_dir.$fn);
    echo "Uploaded: " . htmlentities($fn);
}
?>
<form method="post" enctype="multipart/form-data">
File: <input type="file" name="file"><br>
<input type="submit" value="Upload">
</form>
