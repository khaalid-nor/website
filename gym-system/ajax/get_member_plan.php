<?php
require_once '../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if (isset($_GET['member_id'])) {
    $member_id = (int)$_GET['member_id'];
    
    $stmt = $pdo->prepare("
        SELECT mp.price 
        FROM members m 
        JOIN membership_plans mp ON m.plan_id = mp.id 
        WHERE m.id = ?
    ");
    $stmt->execute([$member_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        echo json_encode(['success' => true, 'price' => $result['price']]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Member or plan not found']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'ID not provided']);
}
