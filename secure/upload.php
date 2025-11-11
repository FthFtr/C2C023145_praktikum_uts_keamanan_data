<?php
$target_dir = __DIR__ . '/uploads_safe/';
@mkdir($target_dir);
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $tmp = $_FILES['file']['tmp_name'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $tmp);
    $allowed = ['application/pdf','image/png','image/jpeg'];
    if (!in_array($mime, $allowed)) { echo 'Type not allowed'; exit; }
    // generate uuid name
    $name = bin2hex(random_bytes(8)) . '_' . basename($_FILES['file']['name']);
    move_uploaded_file($tmp, $target_dir.$name);
    echo "Uploaded safely: " . htmlentities($name);
}
?>
<form method="post" enctype="multipart/form-data">
File: <input type="file" name="file"><br>
<input type="submit" value="Upload">
</form>
