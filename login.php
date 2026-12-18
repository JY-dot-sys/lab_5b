<?php require 'db.php'; $error=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
 check();
 $q=$db->prepare('SELECT * FROM users WHERE matric=?'); $q->execute([$_POST['matric']]); $u=$q->fetch(PDO::FETCH_ASSOC);
 if ($u && password_verify($_POST['password'],$u['password'])) { session_regenerate_id(true); $_SESSION['matric']=$u['matric']; header('Location: users.php'); exit; }
 $error=true;
}
?>
<!DOCTYPE html><html><head><title>Login</title><link rel="stylesheet" href="style.css"></head><body><h2>Login</h2>
<?php if ($error): ?><p>Invalid username or password, try <a href="login.php">login</a> again.</p><?php endif; ?>
<form method="post"><?= csrf() ?>Matric: <input name="matric" required><br>Password: <input type="password" name="password" required><br><button>Login</button></form><p><a href="register.php">Register</a> here if you have not.</p></body></html>
