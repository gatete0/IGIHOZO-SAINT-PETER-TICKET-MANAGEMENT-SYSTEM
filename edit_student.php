<?php
include('header.php');

// Check ID
if(!isset($_GET['id'])){
    die("<div class='paper text-error'>No ID received</div>" . include('footer.php'));
}

$id = intval($_GET['id']);

// Fetch student
$sql = "SELECT * FROM students WHERE id=$id";
$result = $conn->query($sql);

if($result->rowCount() != 1){
    die("<div class='paper text-error'>Student not found</div>" . include('footer.php'));
}

$student = $result->fetch(PDO::FETCH_ASSOC);
?>

<?php
// Fetch all classes for the dropdown
$classes_sql = "SELECT class_name FROM classes ORDER BY class_name ASC";
$classes_result = $conn->query($classes_sql);
$classes = $classes_result->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="paper" style="max-width: 600px; margin: 0 auto;">
    <h2 style="margin-top: 0; color: var(--primary); font-weight: 500; margin-bottom: 24px;">Edit Student</h2>

    <form method="POST" action="updatestudent.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        
        <div class="md-input-group">
            <label>Name</label>
            <input type="text" name="name" class="md-input" value="<?php echo htmlspecialchars($student['name']); ?>" required>
        </div>

        <div class="md-input-group">
            <label>Class</label>
            <select name="class" class="md-input" required>
                <?php foreach($classes as $class): ?>
                    <option value="<?php echo htmlspecialchars($class['class_name']); ?>" <?php if($class['class_name'] == $student['class']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($class['class_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>





        <div style="display: flex; gap: 10px; margin-top: 24px;">
            <button type="submit" name="update" class="md-btn md-btn-primary" style="flex: 1; height: 42px;">
                <span class="material-icons">save</span> Update Student
            </button>
            <a href="students.php" class="md-btn md-btn-text" style="flex: 1; height: 42px;">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php include('footer.php'); ?>