<?php
include('connection.php');
session_start();

if($_SESSION['role'] !== 'admin'){
    header("Location: dashboard.php");
    exit();
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    
    // Prevent self-deletion
    $stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    
    if($user && $user['username'] !== $_SESSION['username']){
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header("Location: users.php");
exit();
?>
