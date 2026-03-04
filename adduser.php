<?php
include('connection.php');
session_start();

if($_SESSION['role'] !== 'admin'){
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['add_user'])){
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    if($username != ''){
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$username, $password, $role]);
    }
}

header("Location: users.php");
exit();
?>
