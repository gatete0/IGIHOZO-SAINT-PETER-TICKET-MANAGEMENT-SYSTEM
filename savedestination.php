<?php
include('connection.php');
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $fare = $_POST['fare'];

    try {
        $stmt = $conn->prepare("INSERT INTO destinations (name, fare) VALUES (?, ?)");
        $stmt->execute([$name, $fare]);
        header("Location: destinations.php");
        exit();
    } catch (Exception $e) {
        session_start();
        $_SESSION['error'] = "Error adding destination: " . $e->getMessage();
        header("Location: add_destination.php");
        exit();
    }
}
?>
