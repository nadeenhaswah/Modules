<?php
require_once './Module_9/config.php';
require_once './Module_9/DatabaseMySQLi.php';
session_start();

$db = DatabaseMySQLi::getInstance();

$id = $_GET['id'] ?? null;
$token = $_GET['token'] ?? null;

// Validate ID
if (!$id || !is_numeric($id)) {
    die("Invalid ID");
}

// Validate token
if (!$token || $token !== $_SESSION['token']) {
    die("Invalid token");
}

// Delete user
$sql = "DELETE FROM users WHERE id = ?";
$deleted = $db->query($sql, [$id]);

if ($deleted) {
    header("Location: index.php?deleted=1");
    exit;
} else {
    echo "Error deleting user.";
}
