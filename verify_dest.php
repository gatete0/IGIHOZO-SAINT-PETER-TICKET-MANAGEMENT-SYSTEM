<?php
include('connection.php');
$count = $conn->query("SELECT COUNT(*) FROM destinations")->fetchColumn();
echo "TOTAL: " . $count;
?>
