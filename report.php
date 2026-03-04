<?php
include('header.php');

if($_SESSION['role'] !== 'admin'){
    header("Location: payments_list.php");
    exit();
}

// Filter by Paid / Not Paid / All
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'All';
$sql = "SELECT * FROM students";

$params = [];
if($filter == 'Paid'){
    $sql .= " WHERE status = ?";
    $params[] = 'Paid';
} elseif($filter == 'Not Paid'){
    $sql .= " WHERE status = ?";
    $params[] = 'Not Paid';
}

$stmt = $conn->prepare($sql);
$stmt->execute($params);
?>

<div class="paper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="margin: 0; color: var(--primary); font-weight: 500;">School Report - All Students</h2>
        <button class="md-btn md-btn-primary no-print" onclick="window.print()" style="height: 42px;">
            <span class="material-icons">print</span> Print Report
        </button>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="" style="display: flex; gap: 10px; align-items: flex-end; margin-bottom: 24px;" class="no-print">
        <div class="md-input-group" style="margin-bottom: 0; flex: 1; max-width: 300px;">
            <label>Filter by status</label>
            <select name="filter" class="md-input" onchange="this.form.submit()">
                <option value="All" <?php if($filter=='All') echo 'selected'; ?>>All Students</option>
                <option value="Paid" <?php if($filter=='Paid') echo 'selected'; ?>>Paid</option>
                <option value="Not Paid" <?php if($filter=='Not Paid') echo 'selected'; ?>>Not Paid</option>
            </select>
        </div>
    </form>

    <!-- Students Table -->
    <table class="md-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Class</th>
                <th>Destination</th>
                <th>Status</th>
                <th>Amount Paid (RWF)</th>
                <th>Payment Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if($stmt->rowCount() > 0){
                while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                    $statusColor = ($row['status'] == 'Paid') ? 'var(--success)' : 'var(--error)';
                    echo "<tr>";
                    echo "<td style='font-weight: 500;'>".htmlspecialchars($row['name'])."</td>";
                    echo "<td>".htmlspecialchars($row['class'])."</td>";
                    echo "<td>".htmlspecialchars($row['destination'])."</td>";
                    echo "<td style='color: ".$statusColor."; font-weight: 500;'>".$row['status']."</td>";
                    echo "<td>".htmlspecialchars($row['amount_paid'])."</td>";
                    echo "<td>".htmlspecialchars($row['payment_date'])."</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align: center; color: var(--text-secondary);'>No students found</td></tr>";
            }
            ?>
        </tbody>
    </table>

 </div>

<style>
@media print {
    .no-print { display: none !important; }
}
</style>

<?php include('footer.php'); ?>