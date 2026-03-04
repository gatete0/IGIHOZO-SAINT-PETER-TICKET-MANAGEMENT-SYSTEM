<?php
include('connection.php');
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['update'])){
    $id = intval($_POST['id']);
    $class_name = $_POST['class'];
    $name = $_POST['name'];

    $update = "UPDATE students SET
        name='$name',
        class='$class_name'
        WHERE id=$id";

    try {
        $conn->exec($update);
        header("Location: students.php");
        exit();
    } catch(PDOException $e) {
        // Option to pass error to session and display back at Edit Student
        die("Error updating student: " . $e->getMessage());
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>
