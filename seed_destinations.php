<?php
include('connection.php');
$destinations = [
    ['Kigali', 5000],
    ['Gisenyi', 7500],
    ['Butare', 6000],
    ['Musanze', 5500]
];
try {
    $stmt = $conn->prepare("INSERT IGNORE INTO destinations (name, fare) VALUES (?, ?)");
    foreach($destinations as $d) {
        $stmt->execute($d);
    }
    echo "SUCCESS: Seeded destinations.";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
