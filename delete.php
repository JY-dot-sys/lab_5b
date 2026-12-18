<?php require 'db.php'; guard();
if ($_SERVER['REQUEST_METHOD']==='POST') { check(); $db->prepare('DELETE FROM users WHERE matric=?')->execute([$_POST['matric']]); if ($_POST['matric']===$_SESSION['matric']) { session_destroy(); header('Location: login.php'); exit; } }
header('Location: users.php'); exit;
