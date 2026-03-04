<?php
include('connection.php');
$stmt = $conn->query("SELECT setting_value FROM settings WHERE setting_key = 'current_term'");
echo 'Current Term: ' . $stmt->fetchColumn();
?>
