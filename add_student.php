<?php
include('header.php');

$sql = "select * from classes";
$classes = $conn->query($sql);
?>

<div class="paper" style="max-width: 600px; margin: 0 auto;">
    <h2 style="margin-top: 0; color: var(--primary); font-weight: 500; margin-bottom: 24px;">Add New Student</h2>

    <?php
    if(isset($success)) echo "<div style='color: var(--success); background: rgba(56, 142, 60, 0.1); padding: 12px; border-radius: 4px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;'><span class='material-icons'>check_circle</span> $success</div>";
    if(isset($error)) echo "<div style='color: var(--error); background: rgba(211, 47, 47, 0.1); padding: 12px; border-radius: 4px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;'><span class='material-icons'>error_outline</span> $error</div>";
    ?>

    <form method="POST" action="addstudent.php">
        <div class="md-input-group">
            <label>Name</label>
            <input type="text" name="name" class="md-input" required>
        </div>

        <div class="md-input-group">
            <label>Select Class</label>
            <select name="class" class="md-input" required>
            <?php
            while ($c = $classes->fetch(PDO::FETCH_ASSOC))
                {
                    ?>
                    <option value="<?php echo htmlspecialchars($c['class_name']); ?>"> <?php echo htmlspecialchars($c['class_name']); ?></option>
                    <?php
                }
            ?>
            </select>
        </div>





        <div style="display: flex; gap: 10px; margin-top: 24px;">
            <button type="submit" name="submit" class="md-btn md-btn-primary" style="flex: 1; height: 42px;">
                <span class="material-icons">save</span> Add Student
            </button>
            <a href="students.php" class="md-btn md-btn-text" style="flex: 1; height: 42px;">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php include('footer.php'); ?>