<?php
include('header.php'); // Includes session start, auth check, DB connection, sidebar, topbar

// Fetch classes
$sql = "SELECT DISTINCT * FROM classes";
$result = $conn->query($sql);

// Totals
$totalStudents = $conn->query("SELECT COUNT(*) as total FROM students")->fetch(PDO::FETCH_ASSOC)['total'];
$totalPaid = $conn->query("SELECT COUNT(*) as total FROM students WHERE status='Paid'")->fetch(PDO::FETCH_ASSOC)['total'];
$totalNotPaid = $conn->query("SELECT COUNT(*) as total FROM students WHERE status='Not Paid'")->fetch(PDO::FETCH_ASSOC)['total'];
?>

<div style="display: flex; gap: 24px; margin-bottom: 24px;">
    <!-- Stats Cards -->
    <div class="paper" style="flex: 1; border-left: 4px solid var(--primary); text-align: center;">
        <div style="color: var(--text-secondary); font-size: 0.875rem; text-transform: uppercase; font-weight: 500;">Total Students</div>
        <div style="font-size: 2.5rem; color: var(--text-primary); margin-top: 10px; font-weight: 300;"><?php echo $totalStudents; ?></div>
    </div>

    <div class="paper" style="flex: 1; border-left: 4px solid var(--success); text-align: center;">
        <div style="color: var(--text-secondary); font-size: 0.875rem; text-transform: uppercase; font-weight: 500;">Total Paid</div>
        <div style="font-size: 2.5rem; color: var(--success); margin-top: 10px; font-weight: 300;"><?php echo $totalPaid; ?></div>
    </div>

    <div class="paper" style="flex: 1; border-left: 4px solid var(--error); text-align: center;">
        <div style="color: var(--text-secondary); font-size: 0.875rem; text-transform: uppercase; font-weight: 500;">Total Not Paid</div>
        <div style="font-size: 2.5rem; color: var(--error); margin-top: 10px; font-weight: 300;"><?php echo $totalNotPaid; ?></div>
    </div>
</div>

<div class="paper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="margin: 0; color: var(--primary); font-weight: 500;">Classes List</h3>
        <div style="display: flex; gap: 10px;">
            <a href="classes.php" class="md-btn md-btn-text">Manage Classes</a>
            <a href="students.php" class="md-btn md-btn-text">Manage Students</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 16px;">
        <?php
        // Material UI Colors
        $colors = ['#1976d2', '#9c27b0', '#ed6c02', '#2e7d32', '#d32f2f'];
        $i = 0;

        if($result->rowCount() > 0){
            while($row = $result->fetch(PDO::FETCH_ASSOC)){
                $color = $colors[$i % count($colors)];
                echo "<a href='class.php?class=".urlencode($row['class_name'])."' 
                         style='background-color: ".$color."; color: white; padding: 20px; border-radius: 4px; text-decoration: none; text-align: center; font-weight: 500; font-size: 1.1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.2); transition: transform 0.2s;'>
                        ".$row['class_name']."
                      </a>";
                $i++;
            }
        } else {
            echo "<p style='color: var(--text-secondary);'>No classes found</p>";
        }
        ?>
    </div>
</div>

<?php 
include('footer.php'); 
?>