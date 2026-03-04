<?php
include('header.php');

if($_SESSION['role'] !== 'admin'){
    header("Location: payments_list.php");
    exit();
}

/* DELETE STUDENT */
if(isset($_GET['delete'])){
    $delete_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$delete_id]);
    
    // Ensure URL doesn't loop delete command
    echo "<script>window.location.href='students.php';</script>";
    exit();
}

// 1. Fetch current term from settings
$stmt_term = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = 'current_term'");
$stmt_term->execute();
$current_term_val = $stmt_term->fetchColumn() ?: 'Term 1';

// 2. Define terms to display
$all_terms = ['Term 1', 'Term 2', 'Term 3'];
$display_terms = [];
$found_current = false;
foreach ($all_terms as $t) {
    if ($t == $current_term_val) $found_current = true;
    if ($found_current) $display_terms[] = $t;
}

/* SEARCH */
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT s.* FROM students s";
$params = [];

if($search != ''){
    $sql .= " WHERE s.name LIKE ?";
    $params[] = "%$search%";
}

$sql .= " ORDER BY s.id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
?>

<div class="paper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="margin: 0; color: var(--primary); font-weight: 500;">Manage All Students</h2>
        <a href="add_student.php" class="md-btn md-btn-primary" style="height: 42px;">
            <span class="material-icons">person_add</span> Add New Student
        </a>
    </div>

    <!-- Search Box -->
    <form method="GET" style="display: flex; gap: 10px; align-items: flex-end; margin-bottom: 24px;">
        <div class="md-input-group" style="margin-bottom: 0; flex: 1; max-width: 400px;">
            <label>Search student name</label>
            <input type="text" name="search" class="md-input" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <button type="submit" class="md-btn md-btn-primary" style="height: 42px;">
            <span class="material-icons">search</span> Search
        </button>
        <?php if($search != ''): ?>
            <a href="students.php" class="md-btn md-btn-text" style="height: 42px;">Clear</a>
        <?php endif; ?>
    </form>

    <table class="md-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Class</th>
                <?php foreach($display_terms as $term_header): ?>
                    <th style="min-width: 150px;"><?php echo $term_header; ?></th>
                <?php endforeach; ?>
                <th style="text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if($stmt->rowCount() > 0){
                while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                    echo "<tr>";
                    echo "<td>".$row['id']."</td>";
                    echo "<td style='font-weight: 500;'>".htmlspecialchars($row['name'])."</td>";
                    echo "<td>".htmlspecialchars($row['class'])."</td>";
                    
                    // Render Term Columns
                    foreach($display_terms as $t) {
                        echo "<td>";
                        
                        // Fetch payments for this student and term grouped by destination
                        // We need the fare for each destination to check if fully paid
                        $q_pay = "SELECT p.destination, SUM(p.amount) as paid, d.fare 
                                 FROM payments p 
                                 JOIN destinations d ON p.destination = d.name 
                                 WHERE p.student_id = ? AND p.term = ? 
                                 GROUP BY p.destination";
                        $stmt_pay = $conn->prepare($q_pay);
                        $stmt_pay->execute([$row['id'], $t]);
                        $payments = $stmt_pay->fetchAll(PDO::FETCH_ASSOC);
                        
                        if(empty($payments)) {
                            echo "<span style='color: var(--text-secondary); font-size: 0.8rem;'>Not Paid</span>";
                        } else {
                            echo "<div style='display: flex; flex-direction: column; gap: 4px;'>";
                            foreach($payments as $p) {
                                $isPaid = ($p['paid'] >= $p['fare']);
                                $balance = $p['fare'] - $p['paid'];
                                $color = $isPaid ? 'var(--success)' : '#f57c00';
                                $status_text = $isPaid ? 'PAID' : 'PART (Bal: ' . number_format($balance) . ')';
                                
                                echo "<div style='font-size: 0.75rem; border: 1px solid $color; padding: 2px 6px; border-radius: 4px; color: $color; background: rgba(0,0,0,0.02);'>
                                        <div style='font-weight: 600; text-transform: uppercase;'>".htmlspecialchars($p['destination'])."</div>
                                        <div>$status_text</div>
                                      </div>";
                            }
                            echo "</div>";
                        }
                        echo "</td>";
                    }

                    echo "<td style='text-align: right;'>";
                    
                    // Quick pay button - defaults to current term
                    echo "<a href='payment.php?id=".$row['id']."' class='md-btn md-btn-success' style='padding: 4px 10px; font-size: 0.8rem; margin-right: 5px;'>
                            <span class=\"material-icons\" style='font-size: 16px;'>payments</span> Pay
                          </a>";

                    echo "<a href='edit_student.php?id=".$row['id']."' class='md-btn md-btn-primary' style='padding: 4px 10px; font-size: 0.8rem; margin-right: 5px;'>
                                <span class=\"material-icons\" style='font-size: 16px;'>edit</span> Edit
                            </a>
                            <a href='students.php?delete=".$row['id']."' class='md-btn md-btn-error' style='padding: 4px 10px; font-size: 0.8rem;' onclick=\"return confirm('Are you sure you want to delete this student?');\">
                                <span class=\"material-icons\" style='font-size: 16px;'>delete</span> Delete
                            </a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='".(4 + count($display_terms))."' style='text-align: center; color: var(--text-secondary);'>No students found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include('footer.php'); ?>
