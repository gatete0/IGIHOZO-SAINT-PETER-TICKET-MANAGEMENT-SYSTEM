<?php
include('connection.php');
$username = 'testadmin';
$password = password_hash('password123', PASSWORD_DEFAULT);
$role = 'admin';

$stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
$stmt->execute([$username, $password, $role]);
echo "User testadmin created with password password123";
?>
