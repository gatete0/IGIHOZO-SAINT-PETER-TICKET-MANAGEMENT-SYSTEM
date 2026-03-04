<?php
include('connection.php');
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_class'])){
    $new_class = trim($_POST['class_name']);

    if($new_class != ''){
        $check = $conn->query("SELECT * FROM classes WHERE class_name='$new_class'");
        if($check->rowCount() > 0){
            // Pass error via session to display on classes.php
            $_SESSION['error'] = "Class already exists!";
        } else {
            $conn->query("INSERT INTO classes (class_name) VALUES ('$new_class')");
        }
    }
}
header("Location: classes.php");
exit();
?>
