<?php
include('header.php');

// Handle Payment Submission
if(isset($_POST['pay_submit'])){
    $student_id = intval($_POST['student_id']);
    $destination = $_POST['destination'];
    $term = $_POST['term'];
    $amount = $_POST['amount'];
    $date = $_POST['payment_date'];

    if($student_id > 0 && $amount > 0 && !empty($destination) && !empty($term)) {
        // Start transaction
        try {
            $conn->beginTransaction();

            // Get the fare for this destination to determine if it's a full or partial payment
            $stmt_fare = $conn->prepare("SELECT fare FROM destinations WHERE name = ?");
            $stmt_fare->execute([$destination]);
            $fare = $stmt_fare->fetchColumn();

            // Insert into payments table
            $stmt = $conn->prepare("INSERT INTO payments (student_id, destination, term, amount, payment_date) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$student_id, $destination, $term, $amount, $date]);

            // Calculate total paid now for this term/destination
            $stmt_total = $conn->prepare("SELECT SUM(amount) FROM payments WHERE student_id = ? AND destination = ? AND term = ?");
            $stmt_total->execute([$student_id, $destination, $term]);
            $total_paid = $stmt_total->fetchColumn();

            $new_status = ($total_paid >= $fare) ? 'Paid' : 'Partially Paid';

            // Update student status
            $stmt2 = $conn->prepare("UPDATE students SET status=? WHERE id=?");
            $stmt2->execute([$new_status, $student_id]);

            $conn->commit();
            $success = "Payment successfully recorded. Status: <strong>$new_status</strong>";
        } catch(PDOException $e) {
            $conn->rollBack();
            $error = "Error recording payment: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all fields correctly.";
    }
}

// Fetch all students
$students_sql = "SELECT id, name, class FROM students ORDER BY name ASC";
$students_stmt = $conn->query($students_sql);
$students_list = $students_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all destinations and their fares
$dest_sql = "SELECT * FROM destinations ORDER BY name ASC";
$dest_stmt = $conn->query($dest_sql);
$destinations = $dest_stmt->fetchAll(PDO::FETCH_ASSOC);

// Map destinations to fares for JS
$fares_map = [];
foreach($destinations as $d) {
    $fares_map[$d['name']] = $d['fare'];
}

$preselected_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch current term for defaulting
$stmt_curr_term = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = 'current_term'");
$stmt_curr_term->execute();
$default_term = $stmt_curr_term->fetchColumn() ?: 'Term 1';
?>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        height: 42px;
        border: 1px solid rgba(0, 0, 0, 0.23);
        border-radius: 4px;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px;
    }
    .balance-info {
        background: rgba(25, 118, 210, 0.05);
        border: 1px dashed var(--primary);
        padding: 12px;
        border-radius: 4px;
        margin-bottom: 20px;
        display: none;
    }
</style>

<div class="paper" style="max-width: 600px; margin: 0 auto;">
    <h2 style="margin-top: 0; color: var(--success); font-weight: 500; margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
        <span class="material-icons">payments</span> Record Payment
    </h2>

    <?php
    if(isset($success)) {
        echo "<div style='color: var(--success); background: rgba(56, 142, 60, 0.1); padding: 12px; border-radius: 4px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;'>
                <div style='display: flex; align-items: center; gap: 8px;'>
                    <span class='material-icons'>check_circle</span> $success
                </div>
                <div style='display: flex; gap: 8px;'>
                    <a href='payments_list.php' class='md-btn md-btn-primary' style='padding: 4px 12px; font-size: 0.8rem;'>View Ledger</a>
                    <a href='students.php' class='md-btn md-btn-text' style='padding: 4px 12px; font-size: 0.8rem;'>Students</a>
                </div>
              </div>";
    }
    if(isset($error)) {
        echo "<div style='color: var(--error); background: rgba(211, 47, 47, 0.1); padding: 12px; border-radius: 4px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;'>
                <span class='material-icons'>error_outline</span> $error
              </div>";
    }
    ?>

    <!-- Balance Info Display -->
    <div id="balance_display" class="balance-info">
        <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
            <span style="color: var(--text-secondary); font-size: 0.85rem;">Total Fare:</span>
            <span id="fare_text" style="font-weight: 500;">0 RWF</span>
        </div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
            <span style="color: var(--text-secondary); font-size: 0.85rem;">Already Paid:</span>
            <span id="paid_text" style="color: var(--success); font-weight: 500;">0 RWF</span>
        </div>
        <hr style="border: none; border-top: 1px solid rgba(0,0,0,0.1); margin: 8px 0;">
        <div style="display: flex; justify-content: space-between;">
            <span style="color: var(--text-secondary); font-weight: 500;">Outstanding Balance:</span>
            <span id="balance_text" style="color: var(--error); font-weight: 700;">0 RWF</span>
        </div>
    </div>

    <form method="POST" action="payment.php">
        <div class="md-input-group">
            <label>Select Student</label>
            <select name="student_id" id="student_select" class="md-input select2" required>
                <option value="">-- Choose Student --</option>
                <?php foreach($students_list as $student): ?>
                    <option value="<?php echo $student['id']; ?>" <?php if($student['id'] == $preselected_id) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($student['name'] . " (" . $student['class'] . ")"); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="md-input-group">
            <label>Destination</label>
            <div style="flex: 1; display: flex; flex-direction: column;">
                <select name="destination" id="destination_select" class="md-input select2" required>
                    <option value="">-- Select Destination --</option>
                    <?php foreach($destinations as $dest): ?>
                        <option value="<?php echo htmlspecialchars($dest['name']); ?>">
                            <?php echo htmlspecialchars($dest['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div id="new_dest_box" style="margin-top: 8px; font-size: 0.8rem; display: none;">
                    Destination not found? <a href="add_destination.php" target="_blank" style="color: var(--primary); text-decoration: none; font-weight: 500;">+ Create New Destination</a>
                </div>
            </div>
        </div>

        <div class="md-input-group">
            <label>Term</label>
            <select name="term" id="term_select" class="md-input" required>
                <?php 
                $all_terms = ['Term 1', 'Term 2', 'Term 3'];
                $found_current = false;
                foreach($all_terms as $t): 
                    if($t == $default_term) $found_current = true;
                    if($found_current):
                ?>
                    <option value="<?php echo $t; ?>" <?php if($default_term == $t) echo 'selected'; ?>><?php echo $t; ?></option>
                <?php 
                    endif;
                endforeach; 
                ?>
            </select>
        </div>

        <div class="md-input-group">
            <label>Amount (RWF)</label>
            <input type="number" name="amount" id="amount_input" class="md-input" required min="1" placeholder="Enter amount to pay">
        </div>

        <div class="md-input-group">
            <label>Payment Date</label>
            <input type="date" name="payment_date" class="md-input" required value="<?php echo date('Y-m-d'); ?>">
        </div>

        <div style="display: flex; gap: 10px; margin-top: 24px;">
            <button type="submit" name="pay_submit" class="md-btn md-btn-success" style="flex: 1; height: 42px;">
                <span class="material-icons">check</span> Submit Payment
            </button>
            <a href="students.php" class="md-btn md-btn-text" style="flex: 1; height: 42px;">
                Cancel
            </a>
        </div>
    </form>
</div>

<!-- jQuery and Select2 JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    function updateBalance() {
        const studentId = $('#student_select').val();
        const dest = $('#destination_select').val();
        const term = $('#term_select').val();

        if (studentId && dest) {
            $.get('get_balance.php', { student_id: studentId, destination: dest, term: term }, function(data) {
                $('#fare_text').text(data.fare.toLocaleString() + ' RWF');
                $('#paid_text').text(data.total_paid.toLocaleString() + ' RWF');
                $('#balance_text').text(data.balance.toLocaleString() + ' RWF');
                
                $('#amount_input').val(data.balance > 0 ? data.balance : '');
                $('#balance_display').fadeIn();
            });
        } else {
            $('#balance_display').fadeOut();
        }
    }

    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
            language: {
                noResults: function() {
                    $('#new_dest_box').show();
                    return "No results found";
                }
            }
        });

        $('#student_select, #destination_select, #term_select').on('change', updateBalance);

        // Map selection logic for new destinations link
        $('#destination_select').on('select2:select', function() {
            $('#new_dest_box').hide();
        });

        // Trigger balance update if preselected
        if ($('#student_select').val()) {
            updateBalance();
        }
    });
</script>

<?php include('footer.php'); ?>
