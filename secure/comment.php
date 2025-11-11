<?php
$file = 'comments_safe.txt';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $c = $_POST['comment'];
    // escape before storing to avoid stored XSS (also could sanitize)
    $c_safe = htmlspecialchars($c, ENT_QUOTES, 'UTF-8');
    file_put_contents($file, $c_safe . "\n", FILE_APPEND);
}
$comments = file_exists($file) ? file($file) : [];
?>
<form method="post">
Comment: <input name="comment"><br>
<input type="submit" value="Post">
</form>
<h3>Comments:</h3>
<?php foreach($comments as $cm) { echo $cm . "<br>"; } ?>
