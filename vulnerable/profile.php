<?php
// profile access by id parameter, no ownership check
$user_id = $_GET['id'] ?? '1';
// fake data
$users = [1=>['name'=>'Alice','nim'=>'C2C000001'],2=>['name'=>'Bob','nim'=>'C2C000002']];
$u = $users[$user_id] ?? null;
if ($u) { echo "Name: " . htmlentities($u['name']) . "<br>NIM: " . htmlentities($u['nim']); }
else echo "Not found";
?>
<p>To view other profiles change ?id= parameter.</p>
