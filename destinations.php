<?php
include('header.php');

// Handle deletion
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    try {
        $stmt = $conn->prepare("DELETE FROM destinations WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: destinations.php");
        exit();
    } catch (Exception $e) {
        $error = "Error deleting destination: " . $e->getMessage();
    }
}

// Search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM destinations";
if($search != ''){
    $sql .= " WHERE name LIKE " . $conn->quote("%$search%");
}
$sql .= " ORDER BY name ASC";
$result = $conn->query($sql);
?>

<div class="paper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="margin: 0; color: var(--primary); font-weight: 500;">Manage Destinations</h2>
        <a href="add_destination.php" class="md-btn md-btn-primary">
            <span class="material-icons">add_location_alt</span> Add Destination
        </a>
    </div>

    <?php if(isset($error)) echo "<div style='color: var(--error); background: rgba(211, 47, 47, 0.1); padding: 12px; border-radius: 4px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;'><span class='material-icons'>error_outline</span> $error</div>"; ?>

    <div style="margin-bottom: 24px;">
        <form method="GET" style="display: flex; gap: 10px; align-items: flex-end; max-width: 400px;">
            <div class="md-input-group" style="margin-bottom: 0; flex: 1;">
                <label>Search</label>
                <input type="text" name="search" class="md-input" placeholder="Search destination..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <button type="submit" class="md-btn md-btn-primary" style="height: 42px;">
                <span class="material-icons">search</span>
            </button>
            <?php if($search != ''): ?>
                <a href="destinations.php" class="md-btn md-btn-text" style="height: 42px;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <table class="md-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Destination Name</th>
                <th>Fare (RWF)</th>
                <th style="text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if($result->rowCount() > 0){
                while($row = $result->fetch(PDO::FETCH_ASSOC)){
                    echo "<tr>";
                    echo "<td>".$row['id']."</td>";
                    echo "<td style='font-weight: 500;'>".htmlspecialchars($row['name'])."</td>";
                    echo "<td>".number_format($row['fare'])."</td>";
                    echo "<td style='text-align: right;'>
                            <a href='edit_destination.php?id=".$row['id']."' class='md-btn md-btn-primary' style='padding: 4px 10px; font-size: 0.8rem; margin-right: 5px;'>
                                <span class='material-icons' style='font-size: 16px;'>edit</span>
                            </a>
                            <a href='destinations.php?delete=".$row['id']."' class='md-btn md-btn-error' style='padding: 4px 10px; font-size: 0.8rem;' onclick=\"return confirm('Delete this destination?');\">
                                <span class='material-icons' style='font-size: 16px;'>delete</span>
                            </a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align: center; color: var(--text-secondary);'>No destinations found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include('footer.php'); ?>
