<?php
include('header.php');
?>

<div class="paper" style="max-width: 500px; margin: 0 auto;">
    <h2 style="margin-top: 0; color: var(--primary); font-weight: 500; margin-bottom: 24px;">Add Destination</h2>

    <form method="POST" action="savedestination.php">
        <div class="md-input-group">
            <label>Name</label>
            <input type="text" name="name" class="md-input" required placeholder="e.g. Kigali">
        </div>

        <div class="md-input-group">
            <label>Fare (RWF)</label>
            <input type="number" name="fare" class="md-input" required placeholder="e.g. 5000">
        </div>

        <div style="display: flex; gap: 10px; margin-top: 24px;">
            <button type="submit" name="submit" class="md-btn md-btn-success" style="flex: 1; height: 42px;">
                <span class="material-icons">save</span> Save
            </button>
            <a href="destinations.php" class="md-btn md-btn-text" style="flex: 1; height: 42px;">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php include('footer.php'); ?>
