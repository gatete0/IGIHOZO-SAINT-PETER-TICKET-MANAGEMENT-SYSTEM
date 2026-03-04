<?php
include('header.php');

// Handle errors from addclass.php if any
if(isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

/* DELETE CLASS */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    $check = $conn->query("SELECT class_name FROM classes WHERE id=$id");
    $class_data = $check->fetch(PDO::FETCH_ASSOC);
    $class_name = $class_data['class_name'];

    $students_check = $conn->query("SELECT COUNT(*) as total FROM students WHERE class='$class_name'");
    $students_total = $students_check->fetch(PDO::FETCH_ASSOC)['total'];

    if($students_total > 0){
        $error = "Cannot delete class. Students exist in this class.";
    } else {
        $conn->query("DELETE FROM classes WHERE id=$id");
        header("Location: classes.php");
        exit();
    }
}

/* SEARCH */
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM classes";

if($search != ''){
    $sql .= " WHERE class_name LIKE '%$search%'";
}

$result = $conn->query($sql);
?>

<div class="paper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="margin: 0; color: var(--primary); font-weight: 500;">Classes Management</h2>
    </div>

    <?php if(isset($error)) echo "<div style='color: var(--error); background: rgba(211, 47, 47, 0.1); padding: 12px; border-radius: 4px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;'><span class='material-icons'>error_outline</span> $error</div>"; ?>

    <div style="display: flex; justify-content: space-between; gap: 24px; flex-wrap: wrap; margin-bottom: 24px;">
        <!-- ADD CLASS FORM -->
        <form method="POST" action="addclass.php" style="display: flex; gap: 10px; align-items: flex-end; flex: 1; min-width: 300px;">
            <div class="md-input-group" style="margin-bottom: 0; flex: 1;">
                <label>Add New Class</label>
                <input type="text" name="class_name" class="md-input" placeholder="e.g S5" required>
            </div>
            <button type="submit" name="add_class" class="md-btn md-btn-success" style="height: 42px;">
                <span class="material-icons">add_box</span> Add Class
            </button>
        </form>

        <!-- SEARCH -->
        <form method="GET" style="display: flex; gap: 10px; align-items: flex-end; flex: 1; min-width: 300px; justify-content: flex-end;">
            <div class="md-input-group" style="margin-bottom: 0; flex: 1; max-width: 300px;">
                <label>Search Classes</label>
                <input type="text" name="search" class="md-input" placeholder="Search class..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <button type="submit" class="md-btn md-btn-primary" style="height: 42px;">
                <span class="material-icons">search</span> Search
            </button>
            <?php if($search != ''): ?>
                <a href="classes.php" class="md-btn md-btn-text" style="height: 42px;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <table class="md-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Class Name</th>
                <th>Total Students</th>
                <th>Total Paid (RWF)</th>
                <th style="text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if($result->rowCount() > 0){
                while($row = $result->fetch(PDO::FETCH_ASSOC)){

                    $class_name = $row['class_name'];

                    $count = $conn->query("SELECT COUNT(*) as total FROM students WHERE class='$class_name'");
                    $total_students = $count->fetch(PDO::FETCH_ASSOC)['total'];

                    $paid = $conn->query("SELECT SUM(amount_paid) as total FROM students WHERE class='$class_name' AND status='Paid'");
                    $total_paid = $paid->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

                    echo "<tr>";
                    echo "<td>".$row['id']."</td>";
                    echo "<td>
                            <a href='class.php?class=".urlencode($class_name)."' style='color: var(--primary); text-decoration: none; font-weight: 500;'>
                                ".$class_name."
                            </a>
                          </td>";
                    echo "<td>".$total_students."</td>";
                    echo "<td>".number_format($total_paid)."</td>";
                    echo "<td style='text-align: right;'>
                            <a href='edit_class.php?id=".$row['id']."' class='md-btn md-btn-primary' style='padding: 4px 10px; font-size: 0.8rem; margin-right: 5px;'>
                                <span class=".'material-icons'." style='font-size: 16px;'>edit</span> Edit
                            </a>
                            <a href='classes.php?delete=".$row['id']."' class='md-btn md-btn-error' style='padding: 4px 10px; font-size: 0.8rem;' onclick=\"return confirm('Delete this class?');\">
                                <span class=".'material-icons'." style='font-size: 16px;'>delete</span> Delete
                            </a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align: center; color: var(--text-secondary);'>No classes found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include('footer.php'); ?>