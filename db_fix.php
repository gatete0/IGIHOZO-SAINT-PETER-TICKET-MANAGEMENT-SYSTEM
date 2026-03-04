<?php
include('connection.php');
try {
    $conn->exec("ALTER TABLE students MODIFY destination VARCHAR(255) NULL, MODIFY amount_paid DECIMAL(10,2) NULL, MODIFY payment_date DATE NULL;");
    echo "SUCCESS: Database migrated.";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
