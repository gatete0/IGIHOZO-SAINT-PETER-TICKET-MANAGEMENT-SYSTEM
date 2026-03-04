<?php
include('header.php');

$class = isset($_GET['class']) ? $_GET['class'] : '';
if($class == ''){
    die("<div class='paper text-error'>No class selected.</div>" . include('footer.php'));
}

/* DELETE STUDENT */
if(isset($_GET['delete'])){
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM students WHERE id=$delete_id");
    // Ensure URL doesn't loop delete command
    echo "<script>window.location.href='class.php?class=".urlencode($class)."';</script>";
    exit();
}

/* SEARCH */
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM students WHERE class='$class'";

if($search != ''){
    $sql .= " AND name LIKE '%$search%'";
}

$result = $conn->query($sql);

/* TOTALS */
$total_paid = $conn->query("SELECT SUM(amount_paid) as total FROM students WHERE class='$class' AND status='Paid'");
$total_unpaid = $conn->query("SELECT COUNT(*) as total FROM students WHERE class='$class' AND status='Not Paid'");

$paid_amount = $total_paid->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
$unpaid_count = $total_unpaid->fetch(PDO::FETCH_ASSOC)['total'];
?>

<div class="paper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="margin: 0; color: var(--primary); font-weight: 500;">Students in Class: <?php echo htmlspecialchars($class); ?></h2>
        <button class="md-btn md-btn-primary" onclick="window.print()" style="height: 42px;">
            <span class="material-icons">print</span> Print Report
        </button>
    </div>

    <!-- Summary Cards -->
    <div style="display: flex; gap: 24px; margin-bottom: 24px;">
        <div style="flex: 1; padding: 16px; border: 1px solid rgba(0,0,0,0.12); border-radius: 4px; border-left: 4px solid var(--success);">
            <div style="color: var(--text-secondary); font-size: 0.875rem; text-transform: uppercase;">Total Paid Amount</div>
            <div style="font-size: 1.5rem; color: var(--success); font-weight: 500;"><?php echo number_format($paid_amount); ?> RWF</div>
        </div>
        <div style="flex: 1; padding: 16px; border: 1px solid rgba(0,0,0,0.12); border-radius: 4px; border-left: 4px solid var(--error);">
            <div style="color: var(--text-secondary); font-size: 0.875rem; text-transform: uppercase;">Total Unpaid Students</div>
            <div style="font-size: 1.5rem; color: var(--error); font-weight: 500;"><?php echo $unpaid_count; ?></div>
        </div>
    </div>

    <!-- Search Box -->
    <form method="GET" style="display: flex; gap: 10px; align-items: flex-end; margin-bottom: 24px;">
        <input type="hidden" name="class" value="<?php echo htmlspecialchars($class); ?>">
        <div class="md-input-group" style="margin-bottom: 0; flex: 1; max-width: 400px;">
            <label>Search student name</label>
            <input type="text" name="search" class="md-input" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <button type="submit" class="md-btn md-btn-primary" style="height: 42px;">
            <span class="material-icons">search</span> Search
        </button>
        <?php if($search != ''): ?>
            <a href="class.php?class=<?php echo urlencode($class); ?>" class="md-btn md-btn-text" style="height: 42px;">Clear</a>
        <?php endif; ?>
    </form>

    <table class="md-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Destination</th>
                <th>Status</th>
                <th>Amount (RWF)</th>
                <th style="text-align: right;" class="no-print">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if($result->rowCount() > 0){
                while($row = $result->fetch(PDO::FETCH_ASSOC)){
                    $statusColor = ($row['status'] == 'Paid') ? 'var(--success)' : 'var(--error)';
                    echo "<tr>";
                    echo "<td>".$row['id']."</td>";
                    echo "<td style='font-weight: 500;'>".$row['name']."</td>";
                    echo "<td>".$row['destination']."</td>";
                    echo "<td style='color: ".$statusColor."; font-weight: 500;'>".$row['status']."</td>";
                    echo "<td>".number_format($row['amount_paid'])."</td>";
                    echo "<td style='text-align: right;' class='no-print'>
                            <a href='edit_student.php?id=".$row['id']."' class='md-btn md-btn-primary' style='padding: 4px 10px; font-size: 0.8rem; margin-right: 5px;'>
                                <span class=".'material-icons'." style='font-size: 16px;'>edit</span> Edit
                            </a>
                            <a href='class.php?class=".urlencode($class)."&delete=".$row['id']."' class='md-btn md-btn-error' style='padding: 4px 10px; font-size: 0.8rem;' onclick=\"return confirm('Are you sure you want to delete this student?');\">
                                <span class=".'material-icons'." style='font-size: 16px;'>delete</span> Delete
                            </a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align: center; color: var(--text-secondary);'>No students found</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div style="margin-top: 24px;" class="no-print">
        <a href="dashboard.php" class="md-btn md-btn-text">
            <span class="material-icons">arrow_back</span> Back to Dashboard
        </a>
    </div>
</div>

<style>
@media print {
    .no-print { display: none !important; }
}
</style>

<?php include('footer.php'); ?>