<?php
// vulnerable login - DO NOT USE IN PRODUCTION
$db = new SQLite3('data.db');
if (!file_exists('data.db')) {
    $db->exec("CREATE TABLE users(id INTEGER PRIMARY KEY, username TEXT, password TEXT)");
    $db->exec("INSERT INTO users(username,password) VALUES('admin','adminpass')");
}
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $u = $_POST['username']; $p = $_POST['password'];
    $q = "SELECT * FROM users WHERE username='$u' AND password='$p'";
    $res = $db->query($q);
    $row = $res->fetchArray();
    if ($row) { echo "Logged in as: " . htmlentities($row['username']); } else { echo "Login failed"; }
}
?>
<form method="post">
Username: <input name="username"><br>
Password: <input name="password"><br>
<input type="submit" value="Login">
</form>
