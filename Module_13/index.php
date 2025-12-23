<?php
require_once './Module_9/config.php';
require_once './Module_9/DatabaseMySQLi.php';
session_start();  // Required for token

$db = DatabaseMySQLi::getInstance();
$result = $db->query("SELECT * FROM users");

// Generate token
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16));
}
?>

<h2>Users List</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>

    <?php while ($user = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $user['id']; ?></td>
            <td><?= htmlspecialchars($user['name']); ?></td>
            <td><?= htmlspecialchars($user['email']); ?></td>
            <td>
                <a href="edit_user.php?id=<?= $user['id']; ?>">Edit</a> |
                <a href="delete.php?id=<?= $user['id']; ?>&token=<?= $_SESSION['token']; ?>"
                    onclick="return confirm('Are you sure you want to delete this user?');">
                    Delete
                </a>
            </td>
        </tr>
    <?php endwhile; ?>

</table>