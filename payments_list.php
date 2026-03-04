<?php
include('header.php');

// Handle Payment Deletion
if(isset($_GET['delete'])){
    $delete_id = intval($_GET['delete']);
    
    // Optional: Get student_id before delete to potentially revert status
    $stmt_find = $conn->prepare("SELECT student_id FROM payments WHERE id = ?");
    $stmt_find->execute([$delete_id]);
    $payment_record = $stmt_find->fetch(PDO::FETCH_ASSOC);
    
    if($payment_record) {
        $sid = $payment_record['student_id'];
        
        // Delete the payment
        $stmt_del = $conn->prepare("DELETE FROM payments WHERE id = ?");
        $stmt_del->execute([$delete_id]);
        
        // Check if student has any other payments left
        $stmt_check = $conn->prepare("SELECT COUNT(*) FROM payments WHERE student_id = ?");
        $stmt_check->execute([$sid]);
        if($stmt_check->fetchColumn() == 0) {
            // Revert student to Not Paid
            $stmt_reset = $conn->prepare("UPDATE students SET status = 'Not Paid' WHERE id = ?");
            $stmt_reset->execute([$sid]);
        }
    }
    
    echo "<script>window.location.href='payments_list.php';</script>";
    exit();
}

// Fetch all payments with student names and classes
$sql = "SELECT p.*, s.name as student_name, s.class as student_class 
        FROM payments p 
        JOIN students s ON p.student_id = s.id 
        ORDER BY p.payment_date DESC, p.id DESC";
$stmt = $conn->query($sql);
?>

<div class="paper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="margin: 0; color: var(--primary); font-weight: 500;">Payments Ledger</h2>
        <a href="payment.php" class="md-btn md-btn-primary" style="height: 42px;">
            <span class="material-icons">add</span> Record New Payment
        </a>
    </div>

    <table class="md-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Class</th>
                <th>Destination</th>
                <th>Term</th>
                <th>Amount (RWF)</th>
                <th>Date</th>
                <th style="text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if($stmt->rowCount() > 0){
                while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                    echo "<tr>";
                    echo "<td>".$row['id']."</td>";
                    echo "<td style='font-weight: 500;'>".htmlspecialchars($row['student_name'])."</td>";
                    echo "<td>".htmlspecialchars($row['student_class'])."</td>";
                    echo "<td>".htmlspecialchars($row['destination'])."</td>";
                    echo "<td>".htmlspecialchars($row['term'])."</td>";
                    echo "<td>".number_format($row['amount'])."</td>";
                    echo "<td>".htmlspecialchars($row['payment_date'])."</td>";
                    echo "<td style='text-align: right;'>
                            <a href='payments_list.php?delete=".$row['id']."' class='md-btn md-btn-error' style='padding: 4px 10px; font-size: 0.8rem;' onclick=\"return confirm('Are you sure you want to delete this payment record? If this is the only payment, the student will be reset to Not Paid.');\">
                                <span class=\"material-icons\" style='font-size: 16px;'>delete</span> Delete
                            </a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8' style='text-align: center; color: var(--text-secondary);'>No payment records found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include('footer.php'); ?>
