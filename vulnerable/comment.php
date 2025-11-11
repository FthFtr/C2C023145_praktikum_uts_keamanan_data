<?php
$file = 'comments.txt';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $c = $_POST['comment'];
    // stored without sanitization -> vulnerable to XSS
    file_put_contents($file, $c . "\n", FILE_APPEND);
}
$comments = file_exists($file) ? file($file) : [];
?>
<form method="post">
Comment: <input name="comment"><br>
<input type="submit" value="Post">
</form>
<h3>Comments:</h3>
<?php foreach($comments as $cm) { echo $cm . "<br>"; } ?>
