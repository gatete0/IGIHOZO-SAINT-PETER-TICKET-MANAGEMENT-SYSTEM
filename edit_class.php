<?php
include('header.php');

if(!isset($_GET['id'])){
    header("Location: classes.php");
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM classes WHERE id = ?");
$stmt->execute([$id]);
$class_data = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$class_data){
    header("Location: classes.php");
    exit();
}
?>

<div class="paper" style="max-width: 500px; margin: 0 auto;">
    <h2 style="margin-top: 0; color: var(--primary); font-weight: 500; margin-bottom: 24px;">Edit Class</h2>

    <form method="POST" action="updateclass.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        
        <div class="md-input-group">
            <label>Class Name</label>
            <input type="text" name="class_name" class="md-input" required value="<?php echo htmlspecialchars($class_data['class_name']); ?>" placeholder="e.g. S4">
        </div>

        <div style="display: flex; gap: 10px; margin-top: 24px;">
            <button type="submit" name="submit" class="md-btn md-btn-primary" style="flex: 1; height: 42px;">
                <span class="material-icons">save</span> Update
            </button>
            <a href="classes.php" class="md-btn md-btn-text" style="flex: 1; height: 42px;">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php include('footer.php'); ?>
