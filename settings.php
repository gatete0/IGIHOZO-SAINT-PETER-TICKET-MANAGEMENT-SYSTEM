<?php
include('header.php');

// Handle update
if(isset($_POST['update_term'])){
    $new_term = $_POST['current_term'];
    $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES ('current_term', ?) 
                            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    $stmt->execute([$new_term]);
    $success = "Current term updated to $new_term.";
}

// Fetch current term
$stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = 'current_term'");
$stmt->execute();
$current_term = $stmt->fetchColumn() ?: 'Term 1';
?>

<div class="paper" style="max-width: 500px; margin: 0 auto;">
    <h2 style="margin-top: 0; color: var(--primary); font-weight: 500; margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
        <span class="material-icons">settings</span> Application Settings
    </h2>

    <?php if(isset($success)): ?>
        <div style="color: var(--success); background: rgba(56, 142, 60, 0.1); padding: 12px; border-radius: 4px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
            <span class="material-icons">check_circle</span> <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="md-input-group">
            <label>Current Academic Term</label>
            <select name="current_term" class="md-input" required>
                <option value="Term 1" <?php if($current_term == 'Term 1') echo 'selected'; ?>>Term 1</option>
                <option value="Term 2" <?php if($current_term == 'Term 2') echo 'selected'; ?>>Term 2</option>
                <option value="Term 3" <?php if($current_term == 'Term 3') echo 'selected'; ?>>Term 3</option>
            </select>
        </div>
        
        <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 24px;">
            This setting determines which terms are displayed as active columns on the Manage Students page.
        </p>

        <button type="submit" name="update_term" class="md-btn md-btn-primary" style="width: 100%; height: 42px;">
            <span class="material-icons">save</span> Save Settings
        </button>
    </form>
</div>

<?php include('footer.php'); ?>
