<?php
include('connection.php');

$sql = "SELECT s.name, s.status,
        (SELECT COALESCE(SUM(d.fare), 0) FROM (SELECT DISTINCT student_id, destination, term FROM payments) p JOIN destinations d ON p.destination = d.name WHERE p.student_id = s.id) as total_due,
        (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE student_id = s.id) as total_paid
        FROM students s";

$stmt = $conn->query($sql);
echo "Verification Results:\n";
echo str_pad("Name", 20) . str_pad("Status", 20) . str_pad("Due", 10) . str_pad("Paid", 10) . str_pad("Balance", 10) . "\n";
echo str_repeat("-", 70) . "\n";

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $balance = $row['total_due'] - $row['total_paid'];
    echo str_pad($row['name'], 20) . 
         str_pad($row['status'], 20) . 
         str_pad($row['total_due'], 10) . 
         str_pad($row['total_paid'], 10) . 
         str_pad($balance, 10) . "\n";
}
?>
