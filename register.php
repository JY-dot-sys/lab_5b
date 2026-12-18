<?php require 'db.php';
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 check();
 if (!in_array($_POST['role'], ['student','lecturer'], true)) exit('Invalid role');
 try {
 $db->prepare('INSERT INTO users VALUES (?,?,?,?)')->execute([trim($_POST['matric']),trim($_POST['name']),password_hash($_POST['password'],PASSWORD_DEFAULT),$_POST['role']]);
 $msg='Registration successful.';
 } catch (PDOException $ex) { $msg='Registration failed. Matric may already exist.'; }
}
?>
<!DOCTYPE html><html><head><title>Registration</title></head><link rel="stylesheet" href="style.css"><body><h2>Registration</h2><p><?= e($msg) ?></p>
<form method="post"><?= csrf() ?>
Matric: <input name="matric" maxlength="10" required><br>
Name: <input name="name" maxlength="100" required><br>
Password: <input type="password" name="password" required><br>
Role: <select name="role" required><option value="">Please select</option><option>student</option><option>lecturer</option></select><br>
<button>Submit</button></form><p><a href="login.php">Login</a></p></body></html>
