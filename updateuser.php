<?php
include('connection.php');
session_start();

if($_SESSION['role'] !== 'admin'){
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['id']) && isset($_POST['new_role'])){
    $id = intval($_POST['id']);
    $new_role = $_POST['new_role'];

    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->execute([$new_role, $id]);
}

header("Location: users.php");
exit();
?>
