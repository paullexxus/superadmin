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
    $sql = "SELECT al.*, u.name as user_name
            FROM activity_logs al
            LEFT JOIN users u ON al.user_id = u.id
            WHERE al.branch_id = ?
            ORDER BY al.created_at DESC
            LIMIT 50"; // Limit to last 50 activities
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $branch_id);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $history = [];
        while ($row = $result->fetch_assoc()) {
            $history[] = [
                'type' => $row['activity_type'],
                'description' => $row['description'],
                'user' => $row['user_name'],
                'timestamp' => $row['created_at']
            ];
        }
        echo json_encode(['success' => true, 'history' => $history]);
    } else {
        throw new Exception("Error fetching branch history");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}