<?php
require_once('../../include/db_connect.php');

header('Content-Type: application/json');

try {
    $sql = "SELECT b.*, 
                   COUNT(DISTINCT p.id) as property_count,
                   COUNT(DISTINCT ba.user_id) as staff_count,
                   COALESCE(MAX(al.created_at), b.created_at) as last_activity
            FROM branches b
            LEFT JOIN properties p ON b.id = p.branch_id
            LEFT JOIN branch_assignments ba ON b.id = ba.branch_id
            LEFT JOIN activity_logs al ON b.id = al.branch_id
            GROUP BY b.id
            ORDER BY b.created_at DESC";
    
    $result = $conn->query($sql);
    if ($result) {
        $branches = [];
        while ($row = $result->fetch_assoc()) {
            $branches[] = $row;
        }
        echo json_encode(['success' => true, 'branches' => $branches]);
    } else {
        throw new Exception("Error fetching branches");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}