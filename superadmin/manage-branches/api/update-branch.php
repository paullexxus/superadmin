<?php
require_once('../../include/db_connect.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $data = $_POST;
    
    if (empty($data['id']) || empty($data['name']) || empty($data['location']) || empty($data['status'])) {
        throw new Exception('Required fields are missing');
    }

    $sql = "UPDATE branches 
            SET name = ?, 
                location = ?, 
                status = ?, 
                notes = ?,
                updated_at = NOW()
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssi', $data['name'], $data['location'], $data['status'], $data['notes'], $data['id']);
    
    if ($stmt->execute()) {
        // Log the activity
        $activity_sql = "INSERT INTO activity_logs (branch_id, user_id, activity_type, description, created_at)
                        VALUES (?, ?, 'UPDATE', 'Branch details updated', NOW())";
        $activity_stmt = $conn->prepare($activity_sql);
        $user_id = $_SESSION['user_id'] ?? null;
        $activity_stmt->bind_param('ii', $data['id'], $user_id);
        $activity_stmt->execute();
        
        echo json_encode(['success' => true, 'message' => 'Branch updated successfully']);
    } else {
        throw new Exception("Error updating branch");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}