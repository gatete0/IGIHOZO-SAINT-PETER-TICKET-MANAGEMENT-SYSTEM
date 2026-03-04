<?php
include('connection.php');

$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
$destination = isset($_GET['destination']) ? $_GET['destination'] : '';
$term = isset($_GET['term']) ? $_GET['term'] : '';

$response = [
    'fare' => 0,
    'total_paid' => 0,
    'balance' => 0
];

if ($student_id > 0 && !empty($destination)) {
    // 1. Get Fare
    $stmt_fare = $conn->prepare("SELECT fare FROM destinations WHERE name = ?");
    $stmt_fare->execute([$destination]);
    $response['fare'] = floatval($stmt_fare->fetchColumn() ?: 0);

    // 2. Get Total Paid for this specific destination and student (and term if applicable)
    // The user didn't specify if balance is per term or overall. 
    // Given the previous setup, payments have a 'term' field. 
    // Usually, tickets/fares are per trip/term. Let's assume balance is per (student, destination, term).
    $sql_paid = "SELECT SUM(amount) FROM payments WHERE student_id = ? AND destination = ?";
    $params = [$student_id, $destination];
    
    if (!empty($term)) {
        $sql_paid .= " AND term = ?";
        $params[] = $term;
    }
    
    $stmt_paid = $conn->prepare($sql_paid);
    $stmt_paid->execute($params);
    $response['total_paid'] = floatval($stmt_paid->fetchColumn() ?: 0);

    // 3. Calculate Balance
    $response['balance'] = max(0, $response['fare'] - $response['total_paid']);
}

header('Content-Type: application/json');
echo json_encode($response);
?>
