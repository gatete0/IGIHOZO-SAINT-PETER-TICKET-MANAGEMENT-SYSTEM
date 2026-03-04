<?php
include('connection.php');
try {
    $conn->exec("DROP TABLE IF EXISTS destinations");
    $conn->exec("CREATE TABLE destinations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        fare DECIMAL(10,2) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "SUCCESS: Destinations table recreated.";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
