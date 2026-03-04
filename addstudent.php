<?php
include('connection.php');

// Handle form submission
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $class = $_POST['class'];

    $sql = "INSERT INTO students (name, class, status, amount_paid) 
            VALUES ('$name', '$class', 'Not Paid', 0)";

    try {
        $conn->exec($sql);
        header("Location: students.php");
        exit();
    } catch(PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>