<?php
include('connection.php');
session_start();

if(isset($_POST['submit'])){
    $id = intval($_POST['id']);
    $new_class_name = trim($_POST['class_name']);

    if(empty($new_class_name)){
        $_SESSION['error'] = "Class name cannot be empty.";
        header("Location: edit_class.php?id=$id");
        exit();
    }

    try {
        // Get old class name
        $stmt = $conn->prepare("SELECT class_name FROM classes WHERE id = ?");
        $stmt->execute([$id]);
        $old_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if($old_data){
            $old_class_name = $old_data['class_name'];

            // Start transaction
            $conn->beginTransaction();

            // Check if new name already exists (if it changed)
            if($old_class_name !== $new_class_name){
                $check = $conn->prepare("SELECT COUNT(*) FROM classes WHERE class_name = ? AND id != ?");
                $check->execute([$new_class_name, $id]);
                if($check->fetchColumn() > 0){
                    $conn->rollBack();
                    $_SESSION['error'] = "Class name already exists.";
                    header("Location: edit_class.php?id=$id");
                    exit();
                }
            }

            // Update class name in classes table
            $update_class = $conn->prepare("UPDATE classes SET class_name = ? WHERE id = ?");
            $update_class->execute([$new_class_name, $id]);

            // Update class name in students table
            if($old_class_name !== $new_class_name){
                $update_students = $conn->prepare("UPDATE students SET class = ? WHERE class = ?");
                $update_students->execute([$new_class_name, $old_class_name]);
            }

            $conn->commit();
            header("Location: classes.php");
            exit();
        } else {
            header("Location: classes.php");
            exit();
        }

    } catch (PDOException $e) {
        if(isset($conn)) $conn->rollBack();
        $_SESSION['error'] = "Error updating class: " . $e->getMessage();
        header("Location: edit_class.php?id=$id");
        exit();
    }
} else {
    header("Location: classes.php");
    exit();
}
