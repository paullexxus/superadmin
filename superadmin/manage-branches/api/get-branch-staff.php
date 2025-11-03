<?php
require_once('../../include/db_connect.php');

header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid branch ID']);
    exit;
}

$branch_id = (int)$_GET['id'];

try {
    $sql = "SELECT u.id, u.name, u.email, u.role, ba.status
            FROM branch_assignments ba
            JOIN users u ON ba.user_id = u.id
            WHERE ba.branch_id = ?
            ORDER BY u.name";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $branch_id);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $staff = [];
        while ($row = $result->fetch_assoc()) {
            $staff[] = $row;
        }
        echo json_encode(['success' => true, 'staff' => $staff]);
    } else {
        throw new Exception("Error fetching staff details");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}