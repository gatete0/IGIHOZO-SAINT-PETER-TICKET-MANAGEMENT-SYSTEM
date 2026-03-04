<?php
include('connection.php');
try {
    $conn->exec("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(50) UNIQUE NOT NULL,
        setting_value VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    
    // Initialize current_term if not exists
    $stmt = $conn->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES ('current_term', 'Term 1')");
    $stmt->execute();
    
    echo "SUCCESS: Settings table created and initialized.";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
