<?php
include('connection.php');
$stmt = $conn->query("SELECT * FROM users");
while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    print_r($row);
}
?>
