<?php
// secure login using SQLite and prepared statements, password hashed (for demo store hashed)
$db = new SQLite3('data.db');
if (!file_exists('data.db')) {
    $db->exec("CREATE TABLE users(id INTEGER PRIMARY KEY, username TEXT, password TEXT)");
    // password 'adminpass' hashed using password_hash in PHP
    $hash = password_hash('adminpass', PASSWORD_DEFAULT);
    $db->exec("INSERT INTO users(username,password) VALUES('admin', '$hash')");
}
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $u = $_POST['username']; $p = $_POST['password'];
    $stmt = $db->prepare('SELECT password FROM users WHERE username = :u');
    $stmt->bindValue(':u', $u, SQLITE3_TEXT);
    $res = $stmt->execute();
    $row = $res->fetchArray(SQLITE3_ASSOC);
    if ($row && password_verify($p, $row['password'])) { echo "Logged in as: " . htmlentities($u); } else { echo "Login failed"; }
}
?>
<form method="post">
Username: <input name="username"><br>
Password: <input name="password"><br>
<input type="submit" value="Login">
</form>
