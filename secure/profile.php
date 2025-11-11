<?php
session_start();
// simple login/ownership simulation
// assume user with id 1 logged in
$_SESSION['user_id'] = 1;
$user_id = intval($_GET['id'] ?? 0);
$users = [1=>['name'=>'Alice','nim'=>'C2C000001'],2=>['name'=>'Bob','nim'=>'C2C000002']];
if ($user_id && $user_id === $_SESSION['user_id']) {
    $u = $users[$user_id];
    echo "Name: " . htmlentities($u['name']) . "<br>NIM: " . htmlentities($u['nim']);
} else {
    echo "Access denied or Not found";
}
?>
<p>You must be owner to view profile.</p>
