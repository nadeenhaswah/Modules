<?php
require_once './Module_9/config.php';
require_once './Module_9/DatabaseMySQLi.php';
$db = DatabaseMySQLi::getInstance();

$id = $_GET['id'] ?? 0;

// Fetch existing user
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $db->query($sql, [$id]);
$user = $stmt->fetch_assoc();

if (!$user) {
    echo "User not found.";
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);

    if (empty($name) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid input.";
    } else {
        $updateSQL = "UPDATE users SET name = ?, email = ? WHERE id = ?";
        $db->query($updateSQL, [$name, $email, $id]);

        // Success → redirect to list
        header("Location: index.php?success=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit User</title></head>
<body>

<h2>Edit User</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="post">
    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($user['name']); ?>" required>
    <br>
    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>
    <br>
    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
