<?php
require_once './Module_9/config.php';
require_once './Module_9/DatabaseMySQLi.php';
$db = DatabaseMySQLi::getInstance();

$result = $db->query("SELECT * FROM users");

?>

<h2>Users List</h2>
<table border="1">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Action</th></tr>
    <?php while($user = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $user['id']; ?></td>
        <td><?= htmlspecialchars($user['name']); ?></td>
        <td><?= htmlspecialchars($user['email']); ?></td>
        <td><a href="edit_user.php?id=<?= $user['id']; ?>">Edit</a></td>
    </tr>
    <?php endwhile; ?>
</table>
