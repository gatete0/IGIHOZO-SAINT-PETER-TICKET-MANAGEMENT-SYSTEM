<?php
include('header.php');

if(!isset($_GET['id'])){
    header("Location: destinations.php");
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM destinations WHERE id = ?");
$stmt->execute([$id]);
$dest = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$dest){
    header("Location: destinations.php");
    exit();
}
?>

<div class="paper" style="max-width: 500px; margin: 0 auto;">
    <h2 style="margin-top: 0; color: var(--primary); font-weight: 500; margin-bottom: 24px;">Edit Destination</h2>

    <form method="POST" action="updatedestination.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        
        <div class="md-input-group">
            <label>Name</label>
            <input type="text" name="name" class="md-input" required value="<?php echo htmlspecialchars($dest['name']); ?>">
        </div>

        <div class="md-input-group">
            <label>Fare (RWF)</label>
            <input type="number" name="fare" class="md-input" required value="<?php echo htmlspecialchars($dest['fare']); ?>">
        </div>

        <div style="display: flex; gap: 10px; margin-top: 24px;">
            <button type="submit" name="submit" class="md-btn md-btn-primary" style="flex: 1; height: 42px;">
                <span class="material-icons">save</span> Update
            </button>
            <a href="destinations.php" class="md-btn md-btn-text" style="flex: 1; height: 42px;">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php include('footer.php'); ?>
