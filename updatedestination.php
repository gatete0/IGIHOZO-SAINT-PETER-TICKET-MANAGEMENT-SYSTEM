<?php
include('connection.php');
if(isset($_POST['submit'])){
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $fare = $_POST['fare'];

    try {
        $stmt = $conn->prepare("UPDATE destinations SET name = ?, fare = ? WHERE id = ?");
        $stmt->execute([$name, $fare, $id]);
        header("Location: destinations.php");
        exit();
    } catch (Exception $e) {
        session_start();
        $_SESSION['error'] = "Error updating destination: " . $e->getMessage();
        header("Location: edit_destination.php?id=$id");
        exit();
    }
}
?>
