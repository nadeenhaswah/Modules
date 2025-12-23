<?php
require 'config.php';
require 'DatabasePDO.php';
require 'DatabaseMySQLi.php';

// ===== PDO TEST =====
echo "<h3>PDO Users</h3>";
$pdo = DatabasePDO::getInstance();
$users = $pdo->getAllUsers();
print_r($users);

// ===== MySQLi TEST =====
echo "<h3>MySQLi Users</h3>";
$mysqli = DatabaseMySQLi::getInstance();
$users2 = $mysqli->getAllUsers();
print_r($users2);
