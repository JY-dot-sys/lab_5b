<?php require 'db.php'; guard();
$matric=$_GET['matric'] ?? '';
$q=$db->prepare('SELECT matric,name,role FROM users WHERE matric=?'); $q->execute([$matric]); $u=$q->fetch(PDO::FETCH_ASSOC); if (!$u) exit('User not found');
if ($_SERVER['REQUEST_METHOD']==='POST') { check(); if (!in_array($_POST['role'],['student','lecturer'],true)) exit('Invalid role'); $db->prepare('UPDATE users SET name=?,role=? WHERE matric=?')->execute([trim($_POST['name']),$_POST['role'],$matric]); header('Location: users.php'); exit; }
?>
<!DOCTYPE html><html><head><title>Update User</title><link rel="stylesheet" href="style.css"></head><body><h2>Update User</h2><form method="post"><?= csrf() ?>Matric: <input value="<?= e($u['matric']) ?>" readonly><br>Name: <input name="name" maxlength="100" value="<?= e($u['name']) ?>" required><br>Access Level: <select name="role"><option <?= $u['role']==='student'?'selected':'' ?>>student</option><option <?= $u['role']==='lecturer'?'selected':'' ?>>lecturer</option></select><br><button>Update</button> <a href="users.php">Cancel</a></form></body></html>
