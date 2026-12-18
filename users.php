<?php require 'db.php'; guard(); $users=$db->query('SELECT matric,name,role FROM users ORDER BY matric')->fetchAll(PDO::FETCH_ASSOC); ?>
<!DOCTYPE html><html><head><title>Users</title><link rel="stylesheet" href="style.css"></head><body><h2>User List</h2>
<table border="1"><tr><th>Matric</th><th>Name</th><th>Level</th><th colspan="2">Action</th></tr>
<?php foreach ($users as $u): ?><tr><td><?= e($u['matric']) ?></td><td><?= e($u['name']) ?></td><td><?= e($u['role']) ?></td><td><a href="update.php?matric=<?= urlencode($u['matric']) ?>">Update</a></td><td><form method="post" action="delete.php" onsubmit="return confirm('Delete this user?')" style="margin:0"><?= csrf() ?><input type="hidden" name="matric" value="<?= e($u['matric']) ?>"><button>Delete</button></form></td></tr><?php endforeach; ?>
</table><p><a href="register.php">Register another user</a></p><form method="post" action="logout.php"><?= csrf() ?><button>Logout</button></form></body></html>
